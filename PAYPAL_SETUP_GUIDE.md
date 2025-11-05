# 🚀 PayPal Setup Guide - Step by Step

## Problem: Card add nahi ho raha / Payment fail ho raha hai

### Solution: PayPal Secret Key add karein

---

## 📋 Step 1: PayPal Developer Dashboard mein jayein

1. Browser mein yeh URL open karein: **https://developer.paypal.com/**
2. Apne PayPal account se **login** karein

---

## 📋 Step 2: Secret Key find karein

1. Left sidebar mein **"Dashboard"** par click karein
2. **"My Apps & Credentials"** section mein jayein
3. Apna app dikhega (jisme Client ID hai)
4. **"Secret"** key ke saath **"Show"** button par click karein
5. Secret key **copy** karein (yeh ek long string hoga)

---

## 📋 Step 3: Secret Key ko project mein add karein

1. Project folder mein `env` file open karein
2. Yeh line find karein:
   ```
   PAYPAL_SECRET = ''
   ```
3. Copy kiye gaye Secret key ko paste karein:
   ```
   PAYPAL_SECRET = 'your_secret_key_here'
   ```
4. File **save** karein

---

## 📋 Step 4: Server restart karein

1. Agar XAMPP/WAMP use kar rahe hain, to **Apache restart** karein
2. Ya terminal mein:
   ```bash
   php spark serve
   ```
   (Agar server already chal raha hai, to stop karke phir se start karein)

---

## 🧪 Step 5: Test karein

1. **Login** karein apni website par
2. Koi **product** select karein
3. **"🛒 Buy Now via PayPal"** button par click karein
4. PayPal checkout page open hoga

---

## 💳 PayPal Sandbox Test Cards

Agar card add karne mein problem ho, to yeh **valid test cards** use karein:

### Visa Card (Success):
```
Card Number: 4032033427505818
Expiry: 01/28 (ya koi future date)
CVV: 123
Name: Test User
```

### Mastercard (Success):
```
Card Number: 5425233430109903
Expiry: 12/25
CVV: 123
Name: Test User
```

### Failed Payment (Testing):
```
Card Number: 4000000000000002
Expiry: 12/25
CVV: 123
```

---

## ❌ Common Errors aur Solutions

### Error 1: "We weren't able to add this card"
**Solution:**
- Secret key add karein
- Valid test card use karein (upar diye gaye)
- Expiry date future hona chahiye

### Error 2: PayPal button load nahi ho raha
**Solution:**
- Browser console (F12) check karein
- Internet connection check karein
- PayPal Client ID sahi hai ya nahi check karein

### Error 3: "PayPal auth failed"
**Solution:**
- `env` file mein `PAYPAL_SECRET` add karein
- Server restart karein
- Secret key sahi copy kiya hai ya nahi check karein

---

## ✅ Checklist

- [ ] PayPal Developer account hai
- [ ] Secret key copy ki hai
- [ ] `env` file mein `PAYPAL_SECRET` add kiya hai
- [ ] Server restart kiya hai
- [ ] Login karke test kiya hai
- [ ] Valid test card use kiya hai

---

## 🆘 Agar abhi bhi problem ho to:

1. Browser console (F12) mein error screenshot lein
2. `env` file check karein (Secret key sahi hai ya nahi)
3. Server logs check karein (`writable/logs/` folder)

---

**Note:** Production mein live credentials use karein. Development ke liye sandbox use karein.

