<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your CoolEx Verification Code</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { background-color: #0f1117; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #e0e0e0; }
  .wrapper { max-width: 540px; margin: 40px auto; padding: 20px; }
  .card { background: linear-gradient(135deg, #1a1d27 0%, #13161f 100%); border: 1px solid rgba(229,57,53,0.15); border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
  .header { background: linear-gradient(135deg, #e53935 0%, #b71c1c 100%); padding: 36px 30px; text-align: center; }
  .header h1 { color: #fff; font-size: 24px; font-weight: 800; margin-top: 12px; }
  .header p { color: rgba(255,255,255,0.8); font-size: 13px; margin-top: 5px; }
  .logo { font-size: 40px; }
  .body { padding: 36px; }
  .greeting { font-size: 17px; font-weight: 700; color: #fff; margin-bottom: 12px; }
  .text { font-size: 14px; color: #a0a0b0; line-height: 1.7; margin-bottom: 28px; }
  .code-box { background: rgba(229,57,53,0.08); border: 2px dashed rgba(229,57,53,0.4); border-radius: 14px; text-align: center; padding: 28px 20px; margin: 28px 0; }
  .code-label { font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: #606070; margin-bottom: 10px; }
  .code { font-size: 48px; font-weight: 900; letter-spacing: 14px; color: #e53935; font-family: 'Courier New', monospace; }
  .code-note { font-size: 12px; color: #505060; margin-top: 10px; }
  .steps { background: rgba(255,255,255,0.03); border-radius: 10px; padding: 18px 20px; margin-top: 24px; }
  .steps p { font-size: 13px; color: #7070a0; line-height: 1.8; }
  .steps strong { color: #c0c0d0; }
  .warning { background: rgba(255,152,0,0.08); border: 1px solid rgba(255,152,0,0.2); border-radius: 10px; padding: 12px 16px; font-size: 12px; color: #906040; margin-top: 20px; }
  .footer { background: rgba(0,0,0,0.3); padding: 20px 36px; text-align: center; }
  .footer p { font-size: 11px; color: #404050; line-height: 1.6; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="card">
    <div class="header">
      <div class="logo">⚡</div>
      <h1>CoolEx Card Shop</h1>
      <p>Your verification code is inside</p>
    </div>
    <div class="body">
      <div class="greeting">Hey <?= htmlspecialchars($first_name) ?>! 👋</div>
      <p class="text">Use the code below to verify your email address on your profile page. This unlocks checkout so you can start ordering cards!</p>

      <div class="code-box">
        <div class="code-label">Your Verification Code</div>
        <div class="code"><?= htmlspecialchars($code) ?></div>
        <div class="code-note">Expires in 24 hours &nbsp;·&nbsp; Do not share this code</div>
      </div>

      <div class="steps">
        <p>
          <strong>How to verify:</strong><br>
          1. Log in to CoolEx Card Shop<br>
          2. Go to your <strong>Profile page</strong><br>
          3. Enter the code above in the verification box<br>
          4. Click <strong>Verify</strong> — you're done! ✅
        </p>
      </div>

      <div class="warning">
        ⚠️ If you didn't create a CoolEx account, you can safely ignore this email.
      </div>
    </div>
    <div class="footer">
      <p>© <?= date('Y') ?> CoolEx Card Shop · This is an automated message, please do not reply.</p>
    </div>
  </div>
</div>
</body>
</html>
