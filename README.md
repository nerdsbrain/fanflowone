# FanFlow WordPress Theme & Plugin

Complete WordPress solution for FanFlow social media growth platform with cyberpunk aesthetic, Stripe payment integration, and member-only access control.

## Contents

This package includes:

1. **fanflow-theme/** - WordPress theme with cyberpunk design
2. **fanflow-membership/** - WordPress plugin with membership and Stripe integration

## Installation

### Step 1: Install Theme

1. Go to WordPress Admin → Appearance → Themes
2. Click "Add New" → "Upload Theme"
3. Select `fanflow-theme.zip` and upload
4. Activate the theme

### Step 2: Install Plugin

1. Go to WordPress Admin → Plugins
2. Click "Add New" → "Upload Plugin"
3. Select `fanflow-membership.zip` and upload
4. Activate the plugin

### Step 3: Configure Stripe

1. Go to WordPress Admin → FanFlow → Settings
2. Enter your Stripe API keys:
   - **Stripe Secret Key** - Your secret API key from Stripe dashboard
   - **Stripe Publishable Key** - Your publishable API key from Stripe dashboard
   - **Stripe Price ID (Starter)** - Price ID for $1/month plan
   - **Stripe Price ID (Premium)** - Price ID for $7/month plan
3. Click "Save Settings"

## Creating Stripe Products & Prices

1. Go to [Stripe Dashboard](https://dashboard.stripe.com)
2. Navigate to Products → Create Product
3. Create two products:

   **Product 1: FanFlow Starter**
   - Name: FanFlow Starter
   - Type: Service
   - Price: $1.00 USD
   - Billing Period: Monthly (recurring)
   - Save the Price ID

   **Product 2: FanFlow Premium**
   - Name: FanFlow Premium
   - Type: Service
   - Price: $7.00 USD
   - Billing Period: Monthly (recurring)
   - Save the Price ID

4. Copy the Price IDs to the plugin settings

## Using Shortcodes

### Pricing Table
```
[fanflow_pricing]
```
Displays the pricing comparison table with subscribe buttons.

### Dashboard
```
[fanflow_dashboard]
```
Shows member dashboard with stats, notifications, and connected platforms.
(Only visible to logged-in members)

### Subscription Status
```
[fanflow_subscription_status]
```
Displays current subscription details and cancel/reactivate buttons.
(Only visible to logged-in members)

### Member Only Content
```
[fanflow_member_only]
  This content is only visible to members
[/fanflow_member_only]
```

### Non-Member Only Content
```
[fanflow_non_member_only]
  This content is only visible to non-members
[/fanflow_non_member_only]
```

## Creating Pages

Create these pages for your site:

1. **Home** - Use front-page.php template
   - Add hero section, features, how it works, pricing

2. **Pricing** - Create new page
   - Add shortcode: `[fanflow_pricing]`

3. **Dashboard** - Create new page (members only)
   - Add shortcode: `[fanflow_dashboard]`

4. **Subscription** - Create new page (members only)
   - Add shortcode: `[fanflow_subscription_status]`

## Payment Methods Supported

The plugin supports multiple payment methods through Stripe:
- Credit Cards (Visa, Mastercard, American Express, Discover)
- Apple Pay
- Google Pay
- Cash App

## Database Tables

The plugin creates the following tables:

- `wp_fanflow_members` - Member information and subscription tier
- `wp_fanflow_subscriptions` - Subscription details and history
- `wp_fanflow_analytics` - Growth metrics and engagement data
- `wp_fanflow_notifications` - Member notifications
- `wp_fanflow_platform_connections` - Connected social media platforms

## Helper Functions

### Check if user is member
```php
if ( fanflow_is_member( $user_id ) ) {
    // User has active subscription
}
```

### Get subscription tier
```php
$tier = fanflow_get_subscription_tier( $user_id );
// Returns: 'starter', 'premium', or null
```

### Get subscription status
```php
$status = fanflow_get_subscription_status( $user_id );
// Returns: 'active', 'inactive', 'canceled', etc.
```

### Get member notifications
```php
$notifications = fanflow_get_notifications( $user_id, 10 );
```

### Get platform connections
```php
$platforms = fanflow_get_platform_connections( $user_id );
```

### Add notification
```php
fanflow_add_notification(
    $user_id,
    'milestone_reached',
    'Milestone Reached!',
    'You reached 1,000 followers!'
);
```

## Customization

### Theme Colors

Edit `fanflow-theme/style.css` to customize colors:

```css
:root {
    --primary-pink: #ff006e;
    --primary-cyan: #00f5ff;
    --bg-dark: #0a0e27;
    --card-bg: #1a1f3a;
}
```

### Plugin Styling

Edit `fanflow-membership/assets/css/style.css` to customize plugin appearance.

## Troubleshooting

### Stripe payments not working
- Verify Stripe API keys are correct in plugin settings
- Check that Price IDs are valid in Stripe dashboard
- Ensure Stripe webhook is configured (if needed)

### Members can't access dashboard
- Verify user has active subscription
- Check that dashboard page has `[fanflow_dashboard]` shortcode
- Ensure user is logged in

### Notifications not showing
- Check that notifications were added to database
- Verify user ID is correct

## Support

For issues or questions, contact support@fanflow.one

## License

This theme and plugin are proprietary software for FanFlow.

## Version

Version: 1.0.0
