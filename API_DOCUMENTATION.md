# BinaryPro — REST API Reference (v1)

Base URL: `/api/v1`  
Authentication: Bearer Token (Laravel Sanctum) via `Authorization: Bearer <TOKEN>` header.

---

## 1. Authentication Endpoints

### Login
* **Endpoint:** `POST /api/v1/auth/login`
* **Headers:** `Content-Type: application/json`
* **Body:**
```json
{
  "login": "alex_left",
  "password": "password123",
  "device_name": "iPhone 15 Pro"
}
```
* **Response (200 OK):**
```json
{
  "success": true,
  "message": "Login successful",
  "token": "1|q987wdfyusdfhsdb87634sdf...",
  "user": {
    "id": 2,
    "name": "Alex Johnson",
    "username": "alex_left",
    "email": "alex@binarypro.test",
    "role": "member",
    "member_code": "BP-100002"
  }
}
```

### Register Member
* **Endpoint:** `POST /api/v1/auth/register`
* **Body:**
```json
{
  "name": "David Miller",
  "username": "david_m",
  "email": "david@example.com",
  "phone": "+1234567890",
  "password": "password123",
  "sponsor_code": "BP-100001",
  "placement_side": "left"
}
```

### Get Current Profile
* **Endpoint:** `GET /api/v1/auth/me`
* **Headers:** `Authorization: Bearer <TOKEN>`

---

## 2. Member Dashboard & Metrics

### Get Dashboard Statistics
* **Endpoint:** `GET /api/v1/member/dashboard`
* **Headers:** `Authorization: Bearer <TOKEN>`
* **Response:**
```json
{
  "success": true,
  "data": {
    "member_code": "BP-100002",
    "package": "Gold Elite",
    "rank": "Bronze Associate",
    "status": "active",
    "kyc_status": "verified",
    "wallets": {
      "main": 500.0,
      "income": 120.0,
      "fund": 250.0
    },
    "binary_statistics": {
      "left_count": 5,
      "right_count": 3,
      "total_left_bv": 2500.0,
      "total_right_bv": 1500.0,
      "carry_forward_left": 1000.0,
      "carry_forward_right": 0.0,
      "lifetime_matched_bv": 1500.0
    },
    "financial_totals": {
      "total_earned": 650.0,
      "total_withdrawn": 100.0
    },
    "referrals": {
      "total_direct": 4,
      "active_direct": 4
    }
  }
}
```

---

## 3. Binary Genealogy

### Get Tree Nodes (with Depth Limit)
* **Endpoint:** `GET /api/v1/genealogy/binary-tree?depth=3`
* **Headers:** `Authorization: Bearer <TOKEN>`

---

## 4. Wallets & Transfers

### Get Wallet Balances
* **Endpoint:** `GET /api/v1/wallets`

### Get Transaction Ledger History
* **Endpoint:** `GET /api/v1/wallets/transactions?wallet_type=income`

### Member-to-Member Fund Transfer
* **Endpoint:** `POST /api/v1/wallets/transfer`
* **Body:**
```json
{
  "recipient_code": "BP-100003",
  "amount": 50.00,
  "pin": "1234",
  "remarks": "Team incentive"
}
```

---

## 5. Withdrawals

### Request Payout
* **Endpoint:** `POST /api/v1/withdrawals`
* **Body:**
```json
{
  "amount": 100.00,
  "payout_method": "crypto_usdt",
  "payout_details": {
    "crypto_address": "TQ89sdf7sdf...",
    "crypto_network": "TRC20"
  }
}
```

---

## 6. E-PINs

### List My E-PINs
* **Endpoint:** `GET /api/v1/epins`

### Transfer E-PIN to Downline
* **Endpoint:** `POST /api/v1/epins/transfer`
* **Body:**
```json
{
  "epin_code": "EP-ABCD-EFGH-IJKL",
  "recipient_code": "BP-100003",
  "remarks": "Package activation"
}
```
