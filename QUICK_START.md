# FanFlow WordPress - Quick Start Guide

Get FanFlow up and running in 5 minutes!

## 1. Install Theme (2 minutes)

1. Go to **Appearance → Themes → Add New → Upload Theme**
2. Select `fanflow-theme.zip` → Install Now → Activate

## 2. Install Plugin (2 minutes)

1. Go to **Plugins → Add New → Upload Plugin**
2. Select `fanflow-membership.zip` → Install Now → Activate

## 3. Configure Stripe (1 minute)

1. Get your Stripe API keys from [Stripe Dashboard](https://dashboard.stripe.com/apikeys)
2. Go to **FanFlow → Settings**
3. Paste your Secret Key and Publishable Key
4. Save Settings

## 4. Create Stripe Products

1. Go to [Stripe Dashboard](https://dashboard.stripe.com/products)
2. Create two products:
   - **Starter:** $1/month
   - **Premium:** $7/month
3. Copy the Price IDs
4. Go to **FanFlow → Settings**
5. Paste the Price IDs
6. Save Settings

## 5. Create Pages

Create these pages and add the shortcodes:

| Page | Shortcode |
|------|-----------|
| Home | (use Front Page template) |
| Pricing | `[fanflow_pricing]` |
| Dashboard | `[fanflow_dashboard]` |
| Subscription | `[fanflow_subscription_status]` |

## 6. Test Payment

1. Visit your Pricing page
2. Click "Get Started"
3. Create a test account
4. Use test card: `4242 4242 4242 4242`
5. Complete payment
6. You should see the Dashboard

## That's It! 🎉

Your FanFlow site is now live with:
- ✅ Cyberpunk theme
- ✅ Stripe payments (all payment methods)
- ✅ Member-only access
- ✅ Admin dashboard
- ✅ Email notifications

## Next Steps

- Customize theme colors in `fanflow-theme/style.css`
- Add AI content lab features
- Set up email notifications
- Go live with Stripe live keys

## Need Help?

See `INSTALLATION_GUIDE.md` for detailed instructions.

---

**Version:** 1.0.0  
**Support:** support@fanflow.one
