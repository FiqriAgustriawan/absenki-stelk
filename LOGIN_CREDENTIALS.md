# AbsenKi - Login Credentials and Setup Guide

## ✅ Setup Complete!

Your frontend and backend are now connected via localhost:

- **Frontend**: http://localhost:3000 (Next.js)
- **Backend**: http://localhost:8000 (Laravel)

## 🔐 Test Credentials

### Regular User Login
- **Username**: `testuser`
- **Password**: `password123`
- Login Type: Uncheck "Login sebagai Admin"

### Admin Login
- **Username**: `admintest`
- **Password**: `admin123`
- Login Type: Check "Login sebagai Admin"

## 🚀 How to Run

### Start Backend (Laravel)
```cmd
cd "c:\Users\hiban\Downloads\Telegram Desktop\absenkiGithub\absenikibackendneww"
php artisan serve --host=127.0.0.1 --port=8000
```

### Start Frontend (Next.js)
```cmd
cd "c:\Users\hiban\Downloads\Telegram Desktop\absenkiGithub\absenkiweb"
npm run dev
```

## 📝 Existing Users in Database

The database currently has 8 users:
1. hibban
2. syauqi
3. madyan
4. ... (and 5 more)

**Note**: The passwords for these existing users are unknown. You'll need to either:
- Ask the original developer for the passwords
- Reset them in the database using Laravel Tinker (see below)
- Use the test credentials provided above

## 🔧 Reset Password for Existing User

If you need to reset a password for any existing user:

```cmd
cd "c:\Users\hiban\Downloads\Telegram Desktop\absenkiGithub\absenikibackendneww"
php artisan tinker --execute="$user = App\Models\User::where('username', 'hibban')->first(); $user->password = bcrypt('newpassword123'); $user->save(); echo 'Password updated for: ' . $user->username . PHP_EOL;"
```

Replace:
- `'hibban'` with the username you want to update
- `'newpassword123'` with your desired password

## 🐛 Troubleshooting

### 401 Unauthorized Error
This means the username or password is incorrect. Make sure you're using the correct test credentials above.

### CORS Error
The backend is already configured to accept requests from `http://localhost:3000`. If you still get CORS errors:

```cmd
cd "c:\Users\hiban\Downloads\Telegram Desktop\absenkiGithub\absenikibackendneww"
php artisan config:clear
php artisan cache:clear
```

### Backend Not Running
Check if Laravel is running on port 8000:
```cmd
netstat -ano | findstr :8000
```

If nothing shows up, start the Laravel server using the command above.

### Frontend Not Running
Check if Next.js is running on port 3000:
```cmd
netstat -ano | findstr :3000
```

## 📊 Database Configuration

The backend is connected to MySQL:
- **Host**: localhost
- **Port**: 3306
- **Database**: absenki
- **Username**: root
- **Password**: userroot

Make sure your MySQL server is running and the database exists.

## ✨ What Was Changed

1. **Frontend API Configuration** (`absenkiweb/app/services/api.ts`)
   - Changed API base URL from `http://192.168.138.95:8000` to `http://localhost:8000`
   
2. **Backend CORS Configuration** (`absenikibackendneww/config/cors.php`)
   - Already configured to allow `http://localhost:3000`

3. **Test Users Created**
   - Regular user: testuser / password123
   - Admin user: admintest / admin123

## 📱 Next Steps

1. Start both servers (backend and frontend)
2. Open http://localhost:3000 in your browser
3. Try logging in with the test credentials
4. Explore the application features!

---

**Need help?** Check the browser console (F12) for detailed error messages.
