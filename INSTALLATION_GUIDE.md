# FanFlow WordPress Installation Guide

Complete step-by-step guide to install and configure FanFlow theme and plugin on your WordPress site.

## Prerequisites

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Stripe account with API keys
- Administrator access to WordPress

## Installation Steps

### Step 1: Install FanFlow Theme

1. **Download the theme**
   - Download `fanflow-theme.zip` from this package

2. **Upload to WordPress**
   - Go to WordPress Admin Dashboard
   - Navigate to **Appearance → Themes**
   - Click **Add New**
   - Click **Upload Theme**
   - Select `fanflow-theme.zip` and click **Install Now**

3. **Activate the theme**
   - After installation, click **Activate**
   - The FanFlow theme is now active

### Step 2: Install FanFlow Membership Plugin

1. **Download the plugin**
   - Download `fanflow-membership.zip` from this package

2. **Upload to WordPress**
   - Go to WordPress Admin Dashboard
   - Navigate to **Plugins → Add New**
   - Click **Upload Plugin**
   - Select `fanflow-membership.zip` and click **Install Now**

3. **Activate the plugin**
   - After installation, click **Activate Plugin**
   - The FanFlow Membership plugin is now active

### Step 3: Configure Stripe API Keys

1. **Get Stripe API Keys**
   - Log in to [Stripe Dashboard](https://dashboard.stripe.com)
   - Go to **Developers → API Keys**
   - Copy your **Secret Key** and **Publishable Key**

2. **Add Keys to FanFlow**
   - Go to WordPress Admin Dashboard
   - Navigate to **FanFlow → Settings**
   - Paste your Stripe keys:
     - **Stripe Secret Key** - Your secret API key
     - **Stripe Publishable Key** - Your publishable API key
   - Click **Save Settings**

### Step 4: Create Stripe Products & Prices

1. **Create Starter Product**
   - Go to [Stripe Dashboard](https://dashboard.stripe.com)
   - Navigate to **Products → Create Product**
   - **Product Name:** FanFlow Starter
   - **Type:** Service
   - **Price:** $1.00 USD
   - **Billing Period:** Monthly (recurring)
   - Click **Create Product**
   - Copy the **Price ID** (starts with `price_`)

2. **Create Premium Product**
   - Click **Create Product** again
   - **Product Name:** FanFlow Premium
   - **Type:** Service
   - **Price:** $7.00 USD
   - **Billing Period:** Monthly (recurring)
   - Click **Create Product**
   - Copy the **Price ID**

3. **Add Price IDs to FanFlow**
   - Go to WordPress Admin Dashboard
   - Navigate to **FanFlow → Settings**
   - Paste the Price IDs:
     - **Stripe Price ID (Starter)** - Paste the Starter price ID
     - **Stripe Price ID (Premium)** - Paste the Premium price ID
   - Click **Save Settings**

### Step 5: Create Pages

Create the following pages for your site:

#### Home Page
1. Go to **Pages → Add New**
2. **Title:** Home
3. **Template:** Front Page (select from page template dropdown)
4. **Content:** Leave blank (theme handles it)
5. **Publish**

#### Pricing Page
1. Go to **Pages → Add New**
2. **Title:** Pricing
3. **Content:** Add shortcode:
   ```
   [fanflow_pricing]
   ```
4. **Publish**

#### Dashboard Page (Members Only)
1. Go to **Pages → Add New**
2. **Title:** Dashboard
3. **Content:** Add shortcode:
   ```
   [fanflow_dashboard]
   ```
4. **Publish**

#### Subscription Page (Members Only)
1. Go to **Pages → Add New**
2. **Title:** Subscription
3. **Content:** Add shortcode:
   ```
   [fanflow_subscription_status]
   ```
4. **Publish**

### Step 6: Configure Navigation

1. Go to **Appearance → Menus**
2. Create a new menu called "Main Menu"
3. Add the following pages:
   - Home
   - Pricing
   - Dashboard (members only)
   - Subscription (members only)
4. Set as **Display location:** Primary Menu
5. Save Menu

### Step 7: Test the Setup

1. **Test Non-Member Access**
   - Visit your home page (not logged in)
   - You should see the landing page with pricing

2. **Test Member Access**
   - Click "Get Started" button
   - You should be redirected to login/signup
   - Create a test account

3. **Test Payment**
   - In Stripe test mode, use card: `4242 4242 4242 4242`
   - Expiry: Any future date
   - CVC: Any 3 digits
   - Complete the payment

4. **Test Member Dashboard**
   - After payment, you should be redirected to dashboard
   - You should see member-only content

## Stripe Test Cards

Use these test cards in Stripe test mode:

| Card Type | Number | Expiry | CVC |
|-----------|--------|--------|-----|
| Visa | 4242 4242 4242 4242 | Any future date | Any 3 digits |
| Mastercard | 5555 5555 5555 4444 | Any future date | Any 3 digits |
| American Express | 3782 822463 10005 | Any future date | Any 4 digits |
| Discover | 6011 1111 1111 1117 | Any future date | Any 3 digits |

## Using Shortcodes

### Display Pricing Table
```
[fanflow_pricing]
```
Shows the pricing comparison with subscribe buttons.

### Display Member Dashboard
```
[fanflow_dashboard]
```
Shows member analytics, notifications, and connected platforms.
(Only visible to logged-in members)

### Display Subscription Status
```
[fanflow_subscription_status]
```
Shows current subscription details with cancel/reactivate options.
(Only visible to logged-in members)

### Member-Only Content
```
[fanflow_member_only]
  This content is only visible to members
[/fanflow_member_only]
```

### Non-Member Content
```
[fanflow_non_member_only]
  This content is only visible to non-members
[/fanflow_non_member_only]
```

## Admin Features

### View Members
- Go to **FanFlow → Members**
- See all registered members with their subscription tier and status

### View Subscriptions
- Go to **FanFlow → Subscriptions**
- See all subscription history with payment amounts and renewal dates

### Manage Settings
- Go to **FanFlow → Settings**
- Configure Stripe API keys and price IDs

## Troubleshooting

### Payments Not Working
- Verify Stripe API keys are correct
- Check that Price IDs are valid in Stripe dashboard
- Ensure you're using test cards in test mode

### Members Can't Access Dashboard
- Verify user has active subscription in **FanFlow → Members**
- Check that dashboard page has `[fanflow_dashboard]` shortcode
- Ensure user is logged in

### Theme Not Displaying Correctly
- Clear WordPress cache
- Deactivate other plugins temporarily
- Check browser console for JavaScript errors

### Emails Not Sending
- Verify WordPress email configuration
- Check WordPress email logs
- Ensure admin email is set in WordPress settings

## Support

For issues or questions:
- Email: support@fanflow.one
- Check the README.md for more information

## Next Steps

1. **Customize Theme Colors**
   - Edit `fanflow-theme/style.css` to change colors

2. **Add AI Features**
   - Integrate AI content lab later

3. **Set Up Email Notifications**
   - Configure SMTP for email delivery

4. **Go Live**
   - Switch Stripe from test mode to live mode
   - Update API keys with live keys
   - Test with real payments

## Version

FanFlow WordPress Theme & Plugin v1.0.0
