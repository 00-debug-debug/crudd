# QuickLend — Demo Presentation Script

> **Audience:** Client / Stakeholder walkthrough  
> **Duration:** ~15–20 minutes  
> **Login:** admin@quicklend.com / admin123  
> **Before you start:** Run `php artisan db:seed --class=DemoSeeder` to reset the demo data

---

## OPENING (1 min)

> *"This is QuickLend — a lending management system designed to handle everything from borrower registration to loan tracking and payment collection. Let me walk you through the full workflow."*

---

## PART 1 — DASHBOARD (2 min)

**Navigate to:** `/dashboard`

**What to point out:**

- **Stat cards at the top** — show the live summary:
  - Total Borrowers (10), Active Loans (7), Overdue Loans (2), Total Collected
- **Feature cards (Quick Access)** — Borrowers, Loans, Payments, Loan Types
- **Recent Activity table** — latest loans at a glance with status badges

> *"The dashboard gives the lender an instant snapshot of the portfolio — how many loans are active, which ones are overdue, and total collections. Everything is clickable and navigates directly to the detail."*

---

## PART 2 — LOAN TYPES (2 min)

**Navigate to:** Sidebar → **Loan Types**

**What to show:**
- 5 active loan types: Emergency, Personal, Business, Salary, Agricultural
- Each has a default interest rate and max term

> *"Loan types are configurable. The lender can set up different products — a short-term Emergency Loan at 5% versus a Business Loan at 10%. These become the templates when creating a new loan."*

**Demo action:** Click any loan type to show the details — name, description, rate, max term, active toggle.

---

## PART 3 — BORROWERS (3 min)

**Navigate to:** Sidebar → **Borrowers**

### 3a. Borrower List

**What to show:**
- 10 borrowers in the table
- Status badges: **Active** (green) and **Blacklisted** (red) — point out Lorna Bautista
- Search bar — type "Maria" to filter live
- Status filter dropdown — select "Blacklisted" to show only Lorna

> *"Every borrower is registered with their contact details and emergency contact. The system supports blacklisting — a borrower can be flagged if they default, which prevents new loan approvals for that profile."*

### 3b. Individual Borrower — Roberto Mendoza

**Navigate to:** Click **Roberto Mendoza**

**What to show:**
- Full profile: address, phone, email, emergency contact
- **Loan history table** at the bottom — Roberto has **2 loans**:
  - Salary Loan (Paid) ← first loan, completed
  - Personal Loan (Approved) ← second loan, currently active
- Filter the loan list by status — select "Paid" to show only the completed loan

> *"A borrower's profile shows their entire loan history. You can see Roberto is a reliable borrower — he completed his first loan and is currently paying his second. The filter lets you quickly focus on active or paid loans."*

### 3c. Individual Borrower — Lorna Bautista

**Navigate to:** Go back, click **Lorna Bautista**

**What to show:**
- Status badge: **Blacklisted**
- Notes: "Failed to pay Emergency Loan. Unresponsive to collection follow-ups."
- Loan shows **Overdue** — all 3 installments unpaid with escalating penalties

> *"This is what a defaulted borrower looks like. The blacklist note explains why. The system keeps the full loan history even after blacklisting — useful for audit and collection tracking."*

---

## PART 4 — LOANS (5 min)

**Navigate to:** Sidebar → **Loans**

### 4a. Loan List — All Statuses

**What to show:**
- 11 loans in the list — scroll through
- Filter by **Overdue** — shows Maria Santos and Lorna Bautista
- Filter by **Approved** — shows 5 active loans
- Filter by **Paid** — shows the 3 completed loans
- Filter by **Pending** — shows Mark Navarro's application

> *"Loans go through 4 stages: Pending (application), Approved (active and collecting), Overdue (past due date), and Paid (fully settled). The filter makes it easy to focus on what needs attention."*

### 4b. Loan Detail — Juan dela Cruz (Approved, Partial)

**Navigate to:** Filter to Approved → click **Juan dela Cruz's Business Loan (₱15,000)**

**What to show:**
- **Loan Details card** (left): borrower, loan type, amount (₱15,000), rate (10%), term (6 months), released Jan 15, due Jul 15
- **Payment Summary card** (right):
  - Repayment progress bar — 66.7% filled
  - Total Payable: ₱16,500 | Total Paid: ₱11,000 | Remaining: ₱5,500
  - "Record Payment" and "Pay Full Balance" buttons
- **Payment Schedule table** at the bottom:
  - Installments 1–4: **Paid** (green badges), shows payment dates
  - Installments 5–6: **Pending** (gray badges), future due dates
  - Pagination at the bottom of the table

> *"The loan detail shows exactly where the borrower stands. The progress bar gives a visual of repayment progress. The payment schedule breaks it down installment by installment — you can see which ones were paid, when, and what's still due."*

### 4c. Loan Detail — Maria Santos (Overdue)

**Navigate to:** Go back → filter to Overdue → click **Maria Santos's Personal Loan (₱8,000)**

**What to show:**
- Loan status badge: **Overdue** (red)
- Due date is highlighted in red: **Apr 10, 2026** (already passed)
- Payment Summary: ₱5,706.66 paid, ₱2,853.34 remaining
- Payment Schedule:
  - Installments 1–2: Paid
  - Installment 3: **Overdue** row highlighted in red
    - Shows **Penalty: ₱28.53** (1% of the installment for being 1 overdue)
    - "Pay" button still active

> *"When an installment goes overdue, the system automatically applies a penalty. The first overdue installment gets a 1% penalty, the second gets 2%, the third gets 3% — it escalates. The lender can see exactly how much extra is owed."*

### 4d. Create a New Loan (Live Demo)

**Navigate to:** Loans → **New Loan** (top-right button)

**Fill in the form:**
| Field | Value |
|---|---|
| Borrower | Ana Reyes *(she already has one loan — show multi-loan support)* |
| Loan Type | Salary Loan |
| Amount | ₱3,000 |
| Interest Rate | 6% |
| Term | 2 months |
| Date Released | today |
| Status | **Approved** |
| Notes | Second loan — school supplies |

> *"When status is set to Approved, the system automatically generates the payment schedule on save. Let's see that."*

**Click Save** — navigate to the new loan's detail page and show the auto-generated installment schedule.

> *"Two installments, automatically calculated and spaced monthly. The lender doesn't have to compute anything manually."*

---

## PART 5 — PAYMENTS (4 min)

**Navigate to:** Sidebar → **Payments**

### 5a. Payments List

**What to show:**
- All 37 installments across all loans in one table
- Filter by **Overdue** — shows the 4 overdue installments (Maria's + Lorna's 3)
- Filter by **Pending** — shows upcoming unpaid installments

> *"The payments view is the collection dashboard. It shows every installment across every loan. Filter by Overdue to see exactly who needs to be followed up with today."*

### 5b. Record a Single Payment

**Navigate to:** Loans → Juan dela Cruz's loan → click **Pay** on Installment #5

**What to show:**
- The form pre-fills: Borrower (Juan dela Cruz), Installment #5, Amount Due (₱2,750)
- Enter today's date as Payment Date
- Click **Save**

**After saving:**
- Return to the loan detail — Installment #5 is now **Paid**
- Progress bar jumps to 83.3%
- Remaining balance drops to ₱2,750

> *"Recording a payment is one screen. The installment details are pre-filled — the collector just confirms the amount and enters the payment date. The loan summary updates immediately."*

### 5c. Pay Full Balance (Bulk Payment)

**Navigate to:** Loans → Carlo Fernandez's Business Loan (₱25,000, 3 installments remaining)

**Click:** **⚡ Pay Full Balance** (top-right button or in Payment Summary card)

**What to show:**
- The payment form opens with all 3 remaining installments **pre-selected** with checkboxes
- Shows total amount to collect: 3 × ₱4,583.33 + last ₱4,583.35
- Enter a payment date

> *"The Pay Full Balance button pre-selects all remaining installments. This is for when a borrower walks in to settle everything at once. One click, one form, all installments paid."*

**Also show:** The checkbox selection — uncheck one installment, show how the selection updates. Then re-select all.

**Click Save** — return to loan, confirm status changed to **Paid**.

---

## PART 6 — SYSTEM FEATURES RECAP (1 min)

> *"To summarize what the system handles:"*

| Feature | Description |
|---|---|
| Borrower Registry | Full profile with emergency contact, blacklist support |
| Loan Management | 4 statuses, multiple loan types, auto-calculated total payable |
| Payment Scheduling | Auto-generated installments on approval, monthly/weekly/daily terms |
| Overdue Detection | Automatic status update, escalating penalties (1%, 2%, 3%...) |
| Payment Recording | Single installment, partial, bulk, or full balance payoff |
| Audit Trail | All payments recorded with date; edit or clear with confirmation |
| Light/Dark Mode | Toggle in the top-right corner |
| Pagination | All tables are paginated for large datasets |

---

## DATABASE OVERVIEW (if technical audience)

> *"Behind the system, there are 5 main tables:"*

```
loan_types   — configurable loan products
borrowers    — borrower profiles + emergency contacts
loans        — loan records (amount, rate, term, status)
payments     — installment schedule rows (1 row per installment per loan)
users        — system login (admin account)
```

**Key relationships:**
- A **borrower** can have many **loans**
- A **loan** generates many **payment** rows (one per installment)
- Each **payment** row tracks: due date, amount due, penalty, amount paid, payment date, status

**Live counts right now:**

| Table | Records |
|---|---|
| loan_types | 5 |
| borrowers | 10 (9 Active, 1 Blacklisted) |
| loans | 11 (3 Paid, 5 Approved, 2 Overdue, 1 Pending) |
| payments | 37 installments (18 Paid, 15 Pending, 4 Overdue) |

---

## CLOSING

> *"The system is fully CRUD — every record can be created, edited, or deleted with confirmation prompts. Paid loans are read-only to protect the audit trail. The demo data was designed to show all the real-world scenarios: on-time payers, partial payers, overdue borrowers, and defaulted borrowers. Any questions?"*

---

*Reset demo data anytime: `php artisan db:seed --class=DemoSeeder`*
