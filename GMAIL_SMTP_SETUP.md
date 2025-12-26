# Gmail SMTP Setup for Laravel 10

This guide will help you configure Gmail SMTP for email verification in your Laravel application.

## Step 1: Generate Gmail App Password

**Important:** You cannot use your regular Gmail password. You must generate an App Password.

### Instructions:

1. **Enable 2-Step Verification** (if not already enabled):
   - Go to your Google Account: https://myaccount.google.com/
   - Click on **Security** in the left sidebar
   - Under "How you sign in to Google", click **2-Step Verification**
   - Follow the prompts to enable it

2. **Generate App Password**:
   - Go back to **Security** settings
   - Under "How you sign in to Google", click **App passwords**
   - You may need to sign in again
   - Select **Mail** as the app
   - Select **Other (Custom name)** as the device
   - Enter a name like "Laravel App" and click **Generate**
   - **Copy the 16-character password** (it will look like: `abcd efgh ijkl mnop`)
   - **Important:** Remove spaces when using it (use: `abcdefghijklmnop`)

## Step 2: Update .env File

Open your `.env` file and replace the mail configuration with these exact values:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Replace:**
- `your-email@gmail.com` with your actual Gmail address
- `your-16-character-app-password` with the App Password you generated (without spaces)

**Example:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=john.doe@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="john.doe@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Step 3: Clear Config Cache

After updating the `.env` file, you MUST clear the config cache:

```bash
php artisan config:clear
php artisan cache:clear
```

Or run both in one command:
```bash
php artisan config:clear && php artisan cache:clear
```

## Step 4: Test Email Sending

Visit this URL in your browser to test email sending:
```
http://localhost/test-email
```

**Note:** Update the email address in `routes/web.php` (line with `->to('your-test-email@gmail.com')`) to your actual test email before testing.

You should see a JSON response:
```json
{
    "success": true,
    "message": "Test email sent successfully! Check your inbox."
}
```

## Step 5: Email Verification Setup

The User model has been updated to implement `MustVerifyEmail`. This means:

1. When users register, they will receive a verification email
2. They must verify their email before accessing protected routes
3. The verification email will be sent automatically on registration

### To use email verification in your registration:

If you're using Laravel Breeze or Jetstream, email verification is already built-in. Just make sure:

1. Your registration routes are set up
2. The User model implements `MustVerifyEmail` (already done)
3. Your registration controller sends the verification email

### Example Registration Controller:

```php
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect('/');
}
```

## Troubleshooting

### Emails not being received?

1. **Check spam folder** - Gmail might mark it as spam initially
2. **Verify App Password** - Make sure you're using the App Password, not your regular password
3. **Check .env file** - Ensure there are no extra spaces or quotes around values
4. **Clear cache** - Always run `php artisan config:clear` after changing .env
5. **Check logs** - Look in `storage/logs/laravel.log` for error messages
6. **Verify 2-Step Verification** - App Passwords only work with 2-Step Verification enabled

### Common Errors:

**"535-5.7.8 Username and Password not accepted"**
- You're using your regular Gmail password instead of App Password
- Solution: Generate a new App Password and use that

**"Connection timeout"**
- Firewall or network blocking port 587
- Solution: Check if port 587 is open, or try port 465 with `MAIL_ENCRYPTION=ssl`

**"Could not authenticate"**
- Wrong email or password in .env
- Solution: Double-check your .env values and clear config cache

## Alternative: Using Port 465 (SSL)

If port 587 doesn't work, you can use port 465 with SSL:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Summary Checklist

- [ ] Enabled 2-Step Verification on Gmail account
- [ ] Generated App Password (16 characters)
- [ ] Updated .env file with Gmail SMTP settings
- [ ] Replaced `your-email@gmail.com` with actual email
- [ ] Replaced `your-app-password` with actual App Password
- [ ] Ran `php artisan config:clear`
- [ ] Ran `php artisan cache:clear`
- [ ] Tested email sending at `/test-email`
- [ ] Verified User model implements `MustVerifyEmail` (already done)
- [ ] Checked spam folder if emails not received

## Files Modified

1. ✅ `config/mail.php` - Added encryption support
2. ✅ `app/Models/User.php` - Enabled email verification
3. ✅ `routes/web.php` - Added test email route
4. ⚠️ `.env` - **You need to update this manually** (see Step 2)

---

**Need Help?** Check Laravel logs at `storage/logs/laravel.log` for detailed error messages.

