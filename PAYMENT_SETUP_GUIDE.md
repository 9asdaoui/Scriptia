# Payment Setup Guide

This guide helps you configure live payment processing for your e-book marketplace.

## 💳 Stripe Configuration

### 1. Get Your Stripe Keys
1. Visit [Stripe Dashboard](https://dashboard.stripe.com/)
2. Create account or sign in
3. Go to **Developers > API Keys**
4. Copy your **Live** keys (not test keys)

### 2. Update Environment Variables
```bash
STRIPE_KEY=pk_live_your_publishable_key_here
STRIPE_SECRET=sk_live_your_secret_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
```

### 3. Configure Webhooks (Optional)
- Endpoint URL: `https://yourdomain.com/stripe/webhook`
- Events to listen for: `payment_intent.succeeded`

## 🎯 PayPal Configuration

### 1. Create PayPal Business Account
1. Visit [PayPal Developer](https://developer.paypal.com/)
2. Create business account
3. Go to **My Apps & Credentials**
4. Create new app for **Live** environment

### 2. Update Environment Variables
```bash
PAYPAL_MODE=live
PAYPAL_CLIENT_ID=your_live_client_id_here
PAYPAL_CLIENT_SECRET=your_live_client_secret_here
PAYPAL_VALIDATE_SSL=true
```

## 🔐 Security Checklist

- [ ] SSL certificate installed (HTTPS)
- [ ] Environment variables secured
- [ ] Test small transactions first
- [ ] Webhook endpoints secured
- [ ] Error logging configured
- [ ] Backup payment method available

## 📧 Email Configuration

Configure SMTP for order confirmations:
```bash
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host.com
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

## 🚀 Go-Live Process

### 1. Pre-Launch Testing
- Process test transactions with real cards (small amounts)
- Verify order confirmation emails work
- Check download generation and access
- Test refund process if needed

### 2. Launch Checklist
- [ ] Live payment keys configured
- [ ] SSL certificate active
- [ ] Email notifications working
- [ ] Error monitoring setup
- [ ] Customer support ready
- [ ] Terms of service updated
- [ ] Privacy policy published
- [ ] Refund policy clear

### 3. Post-Launch Monitoring
- Monitor transaction success rates
- Watch for payment errors
- Check email delivery rates
- Review customer feedback
- Monitor server performance

## 📞 Support Resources

- **Stripe Support**: [https://support.stripe.com/](https://support.stripe.com/)
- **PayPal Support**: [https://developer.paypal.com/support/](https://developer.paypal.com/support/)
- **Laravel Documentation**: [https://laravel.com/docs](https://laravel.com/docs)

## ⚠️ Important Notes

- **Never commit sensitive keys to version control**
- **Always use HTTPS in production**
- **Test thoroughly before going live**
- **Have a backup plan for payment failures**
- **Keep transaction records for compliance**