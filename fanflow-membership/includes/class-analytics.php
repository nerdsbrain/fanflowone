<?php
/**
 * FanFlow Analytics
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_Analytics {
    /**
     * Record analytics data
     */
    public static function record( $user_id, $platform, $data ) {
        global $wpdb;

        $wpdb->insert(
            "{$wpdb->prefix}fanflow_analytics",
            array(
                'user_id'        => $user_id,
                'platform'       => $platform,
                'followers'      => intval( $data['followers'] ?? 0 ),
                'engagement'     => floatval( $data['engagement'] ?? 0 ),
                'likes'          => intval( $data['likes'] ?? 0 ),
                'comments'       => intval( $data['comments'] ?? 0 ),
                'shares'         => intval( $data['shares'] ?? 0 ),
                'views'          => intval( $data['views'] ?? 0 ),
                'created_at'     => current_time( 'mysql' ),
            ),
            array( '%d', '%s', '%d', '%f', '%d', '%d', '%d', '%d', '%s' )
        );

        // Check for milestones
        self::check_milestones( $user_id, $platform, $data['followers'] ?? 0 );

        // Check for engagement spikes
        self::check_engagement_spike( $user_id, $platform, $data['engagement'] ?? 0 );
    }

    /**
     * Check for follower milestones
     */
    private static function check_milestones( $user_id, $platform, $current_followers ) {
        global $wpdb;

        // Get previous follower count
        $previous = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT followers FROM {$wpdb->prefix}fanflow_analytics 
                WHERE user_id = %d AND platform = %s 
                ORDER BY created_at DESC LIMIT 1 OFFSET 1",
                $user_id,
                $platform
            )
        );

        if ( ! $previous ) {
            return;
        }

        $milestones = array( 100, 500, 1000, 5000, 10000, 50000, 100000, 500000, 1000000 );

        foreach ( $milestones as $milestone ) {
            if ( $previous < $milestone && $current_followers >= $milestone ) {
                // Milestone reached!
                do_action( 'fanflow_milestone_reached', $user_id, $platform, $milestone );

                // Add notification
                FanFlow_Database::add_notification(
                    $user_id,
                    'milestone_reached',
                    'Milestone Reached!',
                    'You reached ' . number_format( $milestone ) . ' followers on ' . ucfirst( $platform ) . '!'
                );

                break;
            }
        }
    }

    /**
     * Check for engagement spikes
     */
    private static function check_engagement_spike( $user_id, $platform, $current_engagement ) {
        global $wpdb;

        // Get average engagement from last 7 days
        $average = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT AVG(engagement) FROM {$wpdb->prefix}fanflow_analytics 
                WHERE user_id = %d AND platform = %s 
                AND created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)",
                $user_id,
                $platform
            )
        );

        if ( ! $average || $average == 0 ) {
            return;
        }

        $spike_percentage = ( ( $current_engagement - $average ) / $average ) * 100;

        // If engagement is 50% higher than average, it's a spike
        if ( $spike_percentage >= 50 ) {
            do_action( 'fanflow_engagement_spike', $user_id, $platform, round( $spike_percentage ) );

            // Add notification
            FanFlow_Database::add_notification(
                $user_id,
                'engagement_spike',
                'Engagement Spike!',
                'Your engagement on ' . ucfirst( $platform ) . ' increased by ' . round( $spike_percentage ) . '%!'
            );
        }
    }

    /**
     * Get analytics for user
     */
    public static function get_analytics( $user_id, $platform = null, $days = 30 ) {
        global $wpdb;

        $where = $wpdb->prepare( 'WHERE user_id = %d', $user_id );

        if ( $platform ) {
            $where .= $wpdb->prepare( ' AND platform = %s', $platform );
        }

        $where .= $wpdb->prepare(
            ' AND created_at > DATE_SUB(NOW(), INTERVAL %d DAY)',
            $days
        );

        $results = $wpdb->get_results(
            "SELECT * FROM {$wpdb->prefix}fanflow_analytics 
            $where 
            ORDER BY created_at DESC"
        );

        return $results;
    }

    /**
     * Get growth summary
     */
    public static function get_growth_summary( $user_id, $platform = null, $days = 30 ) {
        global $wpdb;

        $where = $wpdb->prepare( 'WHERE user_id = %d', $user_id );

        if ( $platform ) {
            $where .= $wpdb->prepare( ' AND platform = %s', $platform );
        }

        $where .= $wpdb->prepare(
            ' AND created_at > DATE_SUB(NOW(), INTERVAL %d DAY)',
            $days
        );

        $results = $wpdb->get_results(
            "SELECT 
                platform,
                MAX(followers) as max_followers,
                MIN(followers) as min_followers,
                AVG(engagement) as avg_engagement,
                SUM(likes) as total_likes,
                SUM(comments) as total_comments,
                SUM(shares) as total_shares,
                SUM(views) as total_views
            FROM {$wpdb->prefix}fanflow_analytics 
            $where 
            GROUP BY platform"
        );

        if ( ! $results ) {
            return array();
        }

        $summary = array();

        foreach ( $results as $result ) {
            $growth = intval( $result->max_followers ) - intval( $result->min_followers );

            $summary[] = array(
                'platform'      => $result->platform,
                'current'       => intval( $result->max_followers ),
                'growth'        => $growth,
                'engagement'    => round( floatval( $result->avg_engagement ), 2 ),
                'likes'         => intval( $result->total_likes ),
                'comments'      => intval( $result->total_comments ),
                'shares'        => intval( $result->total_shares ),
                'views'         => intval( $result->total_views ),
            );
        }

        return $summary;
    }

    /**
     * Get best performing platform
     */
    public static function get_best_platform( $user_id, $days = 30 ) {
        $summary = self::get_growth_summary( $user_id, null, $days );

        if ( empty( $summary ) ) {
            return null;
        }

        usort( $summary, function( $a, $b ) {
            return $b['growth'] - $a['growth'];
        } );

        return $summary[0];
    }

    /**
     * Get engagement trend
     */
    public static function get_engagement_trend( $user_id, $platform = null, $days = 30 ) {
        global $wpdb;

        $where = $wpdb->prepare( 'WHERE user_id = %d', $user_id );

        if ( $platform ) {
            $where .= $wpdb->prepare( ' AND platform = %s', $platform );
        }

        $where .= $wpdb->prepare(
            ' AND created_at > DATE_SUB(NOW(), INTERVAL %d DAY)',
            $days
        );

        $results = $wpdb->get_results(
            "SELECT 
                DATE(created_at) as date,
                AVG(engagement) as engagement
            FROM {$wpdb->prefix}fanflow_analytics 
            $where 
            GROUP BY DATE(created_at)
            ORDER BY date ASC"
        );

        return $results;
    }

    /**
     * Get follower growth trend
     */
    public static function get_follower_trend( $user_id, $platform = null, $days = 30 ) {
        global $wpdb;

        $where = $wpdb->prepare( 'WHERE user_id = %d', $user_id );

        if ( $platform ) {
            $where .= $wpdb->prepare( ' AND platform = %s', $platform );
        }

        $where .= $wpdb->prepare(
            ' AND created_at > DATE_SUB(NOW(), INTERVAL %d DAY)',
            $days
        );

        $results = $wpdb->get_results(
            "SELECT 
                DATE(created_at) as date,
                MAX(followers) as followers
            FROM {$wpdb->prefix}fanflow_analytics 
            $where 
            GROUP BY DATE(created_at)
            ORDER BY date ASC"
        );

        return $results;
    }

    /**
     * Get top content
     */
    public static function get_top_content( $user_id, $platform = null, $limit = 10 ) {
        global $wpdb;

        $where = $wpdb->prepare( 'WHERE user_id = %d', $user_id );

        if ( $platform ) {
            $where .= $wpdb->prepare( ' AND platform = %s', $platform );
        }

        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}fanflow_analytics 
                $where 
                ORDER BY engagement DESC 
                LIMIT %d",
                $limit
            )
        );

        return $results;
    }
}
