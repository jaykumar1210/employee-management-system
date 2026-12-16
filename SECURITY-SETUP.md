# Before deployment

This change disables passwordless login. Back up the database, resolve duplicate employee email addresses, and run migrations/001_secure_login.sql exactly once on existing databases. For clean installations use the updated restaurant_punch.sql. Set unique passwords for existing accounts, including an administrator:

```bash
read -r -s -p 'New password: ' PW; echo
printf '%s' "$PW" | php set_password.php admin@example.com
unset PW
```

Use HTTPS and a restricted DB account through environment variables DB_HOST, DB_NAME, DB_USER and DB_PASS. Administrators can create employees with initial passwords and change roles on the employee management page. Test every role, duplicate punches, payroll totals and foreign-key restrictions before deployment. Payroll figures are simple estimates, not a full payroll calculation.
