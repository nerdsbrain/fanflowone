# FanFlow WordPress - Complete Documentation

## Table of Contents

1. [Overview](#overview)
2. [Installation](#installation)
3. [Configuration](#configuration)
4. [Features](#features)
5. [Shortcodes](#shortcodes)
6. [Admin Features](#admin-features)
7. [Database Schema](#database-schema)
8. [Helper Functions](#helper-functions)
9. [Hooks & Filters](#hooks--filters)
10. [Troubleshooting](#troubleshooting)

## Overview

FanFlow is a complete WordPress solution for managing social media growth with:

- **Cyberpunk Theme** - Modern, high-energy design with neon colors
- **Membership Plugin** - Stripe integration with $1 and $7 tiers
- **Member Dashboard** - Analytics, notifications, platform management
- **Email Notifications** - Milestone alerts, engagement spikes, renewals
- **Admin Panel** - Manage members, subscriptions, and settings

## Installation

See `INSTALLATION_GUIDE.md` for complete installation instructions.

### Quick Install

1. Upload `fanflow-theme.zip` via **Appearance → Themes**
2. Upload `fanflow-membership.zip` via **Plugins**
3. Activate both
4. Configure Stripe keys in **FanFlow → Settings**
5. Create pages with shortcodes

## Configuration

### Stripe Setup

1. **Get API Keys**
   - Log in to [Stripe Dashboard](https://dashboard.stripe.com)
   - Go to **Developers → API Keys**
   - Copy Secret and Publishable keys

2. **Create Products**
   - Create product "FanFlow Starter" at $1/month
   - Create product "FanFlow Premium" at $7/month
   - Copy the Price IDs

3. **Add to FanFlow**
   - Go to **FanFlow → Settings**
   - Paste API keys and Price IDs
   - Save

### Email Configuration

Emails are sent using WordPress default email function. To use SMTP:

1. Install a plugin like "WP Mail SMTP"
2. Configure with your email provider
3. Test email sending

## Features

### Membership System

- **Two Tiers:**
  - Starter: $1/month - Single platform access
  - Premium: $7/month - All platforms + automation

- **Payment Methods:**
  - Credit cards (Visa, Mastercard, Amex, Discover)
  - Apple Pay
  - Google Pay
  - Cash App

- **Subscription Management:**
  - Auto-renewal
  - Cancel/reactivate
  - Upgrade/downgrade

### Member Dashboard

- **Analytics:** Growth metrics, engagement trends
- **Notifications:** Milestone alerts, engagement spikes
- **Platform Management:** Connect/disconnect social accounts
- **Subscription Status:** Current plan, renewal date

### Admin Features

- **Members List:** View all members with tier and status
- **Subscriptions:** View payment history and renewal dates
- **Settings:** Configure Stripe keys and price IDs
- **Analytics:** Track member growth and engagement

### Email Notifications

- **Welcome Email:** When subscription is created
- **Renewal Reminder:** 7 days before renewal
- **Cancellation Email:** When subscription is canceled
- **Milestone Email:** When follower milestone is reached
- **Engagement Spike:** When engagement increases 50%+

## Shortcodes

### [fanflow_pricing]

Displays the pricing table with subscribe buttons.

```
[fanflow_pricing]
```

**Attributes:** None

**Example:**
```
Page: Pricing
Content: [fanflow_pricing]
```

### [fanflow_dashboard]

Displays the member dashboard with stats, notifications, and platforms.

```
[fanflow_dashboard]
```

**Attributes:** None

**Restrictions:** Only visible to logged-in members

**Example:**
```
Page: Dashboard
Content: [fanflow_dashboard]
```

### [fanflow_subscription_status]

Displays subscription details with cancel/reactivate buttons.

```
[fanflow_subscription_status]
```

**Attributes:** None

**Restrictions:** Only visible to logged-in members

**Example:**
```
Page: Subscription
Content: [fanflow_subscription_status]
```

### [fanflow_member_only]

Wraps content to only show to members.

```
[fanflow_member_only]
  Member-only content here
[/fanflow_member_only]
```

**Example:**
```
[fanflow_member_only]
  <h2>Exclusive Member Content</h2>
  <p>This is only visible to members.</p>
[/fanloop_member_only]
```

### [fanflow_non_member_only]

Wraps content to only show to non-members.

```
[fanflow_non_member_only]
  Non-member content here
[/fanflow_non_member_only]
```

**Example:**
```
[fanflow_non_member_only]
  <h2>Join FanFlow Today</h2>
  <p>Subscribe to start growing your followers.</p>
[/fanflow_non_member_only]
```

## Admin Features

### Members Page

**Location:** FanFlow → Members

Shows a table of all members with:
- User name
- Email address
- Subscription tier (Starter/Premium)
- Subscription status (Active/Inactive/Canceled)
- Join date

### Subscriptions Page

**Location:** FanFlow → Subscriptions

Shows a table of all subscriptions with:
- User name
- Subscription tier
- Payment amount
- Status
- Renewal date
- Creation date

### Settings Page

**Location:** FanFlow → Settings

Configure:
- Stripe Secret Key
- Stripe Publishable Key
- Stripe Price ID (Starter)
- Stripe Price ID (Premium)

## Database Schema

### fanflow_members

```sql
CREATE TABLE wp_fanflow_members (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL UNIQUE,
  subscription_tier VARCHAR(20),
  subscription_status VARCHAR(20),
  stripe_customer_id VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### fanflow_subscriptions

```sql
CREATE TABLE wp_fanflow_subscriptions (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  tier VARCHAR(20) NOT NULL,
  amount DECIMAL(10, 2) NOT NULL,
  currency VARCHAR(3) DEFAULT 'USD',
  stripe_subscription_id VARCHAR(255),
  status VARCHAR(20) DEFAULT 'active',
  current_period_start DATETIME,
  current_period_end DATETIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### fanflow_analytics

```sql
CREATE TABLE wp_fanflow_analytics (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  platform VARCHAR(50) NOT NULL,
  followers INT DEFAULT 0,
  engagement FLOAT DEFAULT 0,
  likes INT DEFAULT 0,
  comments INT DEFAULT 0,
  shares INT DEFAULT 0,
  views INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### fanflow_notifications

```sql
CREATE TABLE wp_fanflow_notifications (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  type VARCHAR(50) NOT NULL,
  title VARCHAR(255) NOT NULL,
  message TEXT,
  is_read TINYINT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### fanflow_platform_connections

```sql
CREATE TABLE wp_fanflow_platform_connections (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  platform VARCHAR(50) NOT NULL,
  access_token TEXT,
  is_connected TINYINT DEFAULT 1,
  last_synced DATETIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Helper Functions

### fanflow_is_member( $user_id = null )

Check if user has active subscription.

```php
if ( fanflow_is_member() ) {
    echo "User is a member";
}
```

**Parameters:**
- `$user_id` (int) - User ID. Defaults to current user.

**Returns:** Boolean

### fanflow_get_subscription_tier( $user_id )

Get user's subscription tier.

```php
$tier = fanflow_get_subscription_tier( $user_id );
// Returns: 'starter', 'premium', or null
```

**Parameters:**
- `$user_id` (int) - User ID

**Returns:** String or null

### fanflow_get_subscription_status( $user_id )

Get user's subscription status.

```php
$status = fanflow_get_subscription_status( $user_id );
// Returns: 'active', 'inactive', 'canceled', etc.
```

**Parameters:**
- `$user_id` (int) - User ID

**Returns:** String or null

### fanflow_get_notifications( $user_id, $limit = 10 )

Get user's notifications.

```php
$notifications = fanflow_get_notifications( $user_id, 20 );
```

**Parameters:**
- `$user_id` (int) - User ID
- `$limit` (int) - Number of notifications to retrieve

**Returns:** Array of notification objects

### fanflow_add_notification( $user_id, $type, $title, $message )

Add a notification for user.

```php
fanflow_add_notification(
    $user_id,
    'milestone_reached',
    'Milestone Reached!',
    'You reached 1,000 followers!'
);
```

**Parameters:**
- `$user_id` (int) - User ID
- `$type` (string) - Notification type
- `$title` (string) - Notification title
- `$message` (string) - Notification message

**Returns:** Boolean

### fanflow_get_platform_connections( $user_id )

Get user's connected platforms.

```php
$platforms = fanflow_get_platform_connections( $user_id );
```

**Parameters:**
- `$user_id` (int) - User ID

**Returns:** Array of platform objects

### fanflow_format_currency( $amount, $currency = 'USD' )

Format amount as currency.

```php
echo fanflow_format_currency( 9.99 ); // $9.99
```

**Parameters:**
- `$amount` (float) - Amount to format
- `$currency` (string) - Currency code

**Returns:** Formatted string

## Hooks & Filters

### Actions

#### fanflow_subscription_created

Fired when a subscription is created.

```php
add_action( 'fanflow_subscription_created', function( $user_id, $tier ) {
    // Do something
}, 10, 2 );
```

**Parameters:**
- `$user_id` (int) - User ID
- `$tier` (string) - Subscription tier

#### fanflow_subscription_canceled

Fired when a subscription is canceled.

```php
add_action( 'fanflow_subscription_canceled', function( $user_id ) {
    // Do something
}, 10, 1 );
```

#### fanflow_milestone_reached

Fired when a follower milestone is reached.

```php
add_action( 'fanflow_milestone_reached', function( $user_id, $platform, $milestone ) {
    // Do something
}, 10, 3 );
```

#### fanflow_engagement_spike

Fired when engagement spikes 50%+.

```php
add_action( 'fanflow_engagement_spike', function( $user_id, $platform, $spike_percentage ) {
    // Do something
}, 10, 3 );
```

### Filters

#### fanflow_email_headers

Filter email headers.

```php
add_filter( 'fanflow_email_headers', function( $headers ) {
    $headers[] = 'Bcc: admin@example.com';
    return $headers;
} );
```

## Troubleshooting

### Payments Not Working

**Problem:** Stripe payments fail or don't process

**Solution:**
1. Verify API keys are correct in **FanFlow → Settings**
2. Check that Price IDs are valid in Stripe dashboard
3. Ensure you're using test cards in test mode
4. Check Stripe dashboard for error logs

### Members Can't Access Dashboard

**Problem:** Members see "Please subscribe" message

**Solution:**
1. Check **FanFlow → Members** - verify user has active subscription
2. Verify dashboard page has `[fanflow_dashboard]` shortcode
3. Ensure user is logged in
4. Clear WordPress cache

### Emails Not Sending

**Problem:** Users don't receive emails

**Solution:**
1. Check WordPress email configuration
2. Install WP Mail SMTP for better email delivery
3. Check spam folder
4. Verify admin email is set in WordPress settings

### Theme Not Displaying

**Problem:** Theme looks broken or colors are wrong

**Solution:**
1. Clear WordPress cache
2. Disable other plugins temporarily
3. Check browser console for errors
4. Verify theme is activated in **Appearance → Themes**

### Stripe Webhook Issues

**Problem:** Subscriptions not updating after payment

**Solution:**
1. Go to Stripe dashboard → Developers → Webhooks
2. Verify webhook endpoint is receiving events
3. Check webhook logs for errors
4. Ensure webhook secret is configured

## Support

For issues or questions:
- Email: support@fanflow.one
- Check README.md for more information
- Review INSTALLATION_GUIDE.md for setup help

## Version

FanFlow WordPress Theme & Plugin v1.0.0

Last Updated: February 5, 2026
