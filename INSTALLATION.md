# 🚀 Installation Guide - Modern Dashboard SIG Rawan Banjir

## 📋 Overview

Dashboard modern dan elegan untuk Sistem Informasi Geografis Rawan Banjir menggunakan React + TypeScript dengan integrasi PHP CodeIgniter backend.

## ✨ Key Features Implemented

### 🎨 Design & Visual
- ✅ **Dark mode premium** dengan gradient backgrounds (#1a1f35 → #2d3748)
- ✅ **Glassmorphism effects** dengan backdrop blur pada semua cards
- ✅ **Smooth animations** menggunakan Framer Motion
- ✅ **Typography modern** dengan Inter dan Poppins fonts
- ✅ **Soft shadows** untuk depth perception

### 📊 Yearly Statistics Section (EXACT SPECIFICATIONS)
- ✅ **Year Badge Design:**
  - Gradient background: #2d4a6f → #1e3a5f
  - Border: 1px solid #3b5998
  - Box shadow: 0 4px 12px rgba(0,0,0,0.3)
  - Border-radius: 12px
  - Font: **Poppins, 28px, weight 600**
  - Text color: #e2e8f0
  - Text-shadow glow: 0 2px 8px rgba(255,255,255,0.1)
  - Hover effect: translateY(-2px) dengan shadow lebih intens

- ✅ **Metric Cards - CENTER ALIGNED:**
  - **PENTING:** Text dan jumlah sejajar CENTER dengan icon (bukan di atas)
  - Layout: `display: flex; align-items: center`
  - Icon di kiri: 56x56px dengan margin-right 16px
  - Text container: `flex-direction: column; justify-content: center`
  - Label: font-size 13px, weight 500, letter-spacing 0.5px, opacity 0.8
  - Number: font-size 24px, weight 700, margin-top 4px
  - Card height: **100px fixed**
  - Padding: 20px 24px

- ✅ **Layout & Spacing:**
  - Margin-bottom 32px after year badge
  - Margin-top 48px between year rows
  - Gap 24px between 3 metric cards
  - Grid: `repeat(3, 1fr)` untuk 3 kolom sempurna

### 🗺️ Interactive Features
- ✅ **Leaflet.js maps** dengan custom markers (color-coded by status)
- ✅ **Chart.js** untuk line & bar charts
- ✅ **Skeleton loaders** untuk better UX
- ✅ **Animated counters** pada numbers
- ✅ **Hover effects** dengan scale & shadow transitions
- ✅ **Responsive design** (3 cols → 2 cols → 1 col)

### 🔌 Backend Integration
- ✅ **REST API** dengan CORS enabled
- ✅ PHP Controllers untuk data endpoints
- ✅ Real-time data dari database MySQL

## 🛠️ Prerequisites

### 1. XAMPP
- ✅ Already installed (Apache + MySQL running)
- Database imported and configured

### 2. Node.js (Required for React)
**Status:** ⚠️ **NOT INSTALLED YET**

**Install Now:**
1. Download dari: https://nodejs.org/en/download/
2. Choose: **Windows Installer (.msi) - LTS Version**
3. Run installer dengan pengaturan default
4. Restart terminal setelah install

**Verify installation:**
```bash
node --version    # Should show: v18.x.x or higher
npm --version     # Should show: 9.x.x or higher
```

## 📦 Installation Steps

### Step 1: Install Node.js ⚠️
**MUST DO FIRST!**

Download dan install Node.js dari: https://nodejs.org/

### Step 2: Install React Dependencies

Open **Command Prompt** atau **PowerShell** di folder `dashboard-react/`:

```bash
cd C:\xampp\htdocs\skripsi\dashboard-react
npm install
```

**Expected output:**
```
Installing dependencies...
✓ react@18.2.0
✓ tailwindcss@3.3.6
✓ framer-motion@10.16.16
✓ leaflet@1.9.4
✓ chart.js@4.4.1
... (total ~200MB, 5-10 minutes)
```

### Step 3: Start XAMPP

Ensure:
- ✅ Apache is running (port 80)
- ✅ MySQL is running (port 3306)
- ✅ Database configured

### Step 4: Test Backend API

Open browser dan test:
```
http://localhost/skripsi/api/statistics/yearly
```

Should return JSON with yearly statistics.

### Step 5: Run React Dashboard

```bash
cd C:\xampp\htdocs\skripsi\dashboard-react
npm run dev
```

**Output:**
```
  VITE v5.0.8  ready in 1234 ms

  ➜  Local:   http://localhost:3000/
  ➜  Network: use --host to expose
```

### Step 6: Open Dashboard

Open browser:
```
http://localhost:3000
```

## 🎯 Project Structure

```
skripsi/
├── dashboard-react/              # React Frontend
│   ├── src/
│   │   ├── components/
│   │   │   ├── Header.tsx        # Top navigation
│   │   │   ├── HeroSection.tsx   # Main dashboard card
│   │   │   ├── StatusCards.tsx   # 3 status cards
│   │   │   ├── YearlyStatistics.tsx  # ⭐ CENTER ALIGNED
│   │   │   ├── MapView.tsx       # Leaflet map
│   │   │   ├── ChartView.tsx     # Charts
│   │   │   └── SkeletonLoader.tsx
│   │   ├── store/                # Zustand state
│   │   ├── types/                # TypeScript types
│   │   ├── utils/                # API utils
│   │   ├── App.tsx               # Main app
│   │   └── main.tsx              # Entry point
│   ├── package.json
│   ├── tailwind.config.js        # Custom colors & animations
│   └── vite.config.ts
│
└── application/
    └── controllers/
        └── Api/                  # PHP API Controllers
            ├── Dashboard.php     # /api/dashboard/stats
            ├── Statistics.php    # /api/statistics/yearly
            ├── Kelurahan.php     # /api/kelurahan
            └── ClusterApi.php    # /api/cluster/results
```

## 🔧 Configuration

### React API Connection

File: `dashboard-react/vite.config.ts`

```typescript
server: {
  port: 3000,
  proxy: {
    '/api': {
      target: 'http://localhost:80',
      changeOrigin: true,
      rewrite: (path) => path.replace(/^\/api/, '/skripsi/api')
    }
  }
}
```

### PHP CORS Headers

Already configured in all API controllers:
```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');
```

## 🎨 Color Scheme

```css
/* Primary Colors */
--primary-dark: #1a1f35
--primary-medium: #2d3748
--primary-accent: #1e3a5f
--primary-border: #3b5998

/* Status Colors */
--danger: #ef4444    /* Sangat Rawan */
--warning: #f59e0b   /* Rawan */
--success: #10b981   /* Tidak Rawan */
```

## 📱 Responsive Breakpoints

- **Desktop:** ≥1024px → 3 columns
- **Tablet:** 768-1023px → 2 columns
- **Mobile:** <768px → 1 column (full width)

## 🚨 Troubleshooting

### Problem: `npm: command not found`
**Solution:** Install Node.js terlebih dahulu dari nodejs.org

### Problem: Port 3000 already in use
**Solution:** 
```bash
# Kill process on port 3000
netstat -ano | findstr :3000
taskkill /PID <PID> /F

# Or change port in vite.config.ts
```

### Problem: API returns 404
**Solution:**
- Check Apache is running
- Verify routes in `application/config/routes.php`
- Clear CodeIgniter cache

### Problem: CORS Error
**Solution:** Already fixed! CORS headers included in all API controllers.

### Problem: Map not displaying
**Solution:**
- Check database `koordinat_lat` dan `koordinat_lng` columns
- Ensure Leaflet CSS is loaded
- Check browser console for errors

### Problem: Charts not showing
**Solution:**
- Verify Chart.js is installed: `npm list chart.js`
- Check data format in API response
- Open browser console for errors

## 🎓 Usage

### Development Mode
```bash
npm run dev
```
Hot reload enabled, changes appear instantly.

### Production Build
```bash
npm run build
```
Creates optimized build in `dist/` folder.

### Preview Production Build
```bash
npm run preview
```

## 📊 API Endpoints

### Get Dashboard Stats
```
GET /api/dashboard/stats
Response: {
  total_kelurahan: 55,
  sangat_rawan_total: 14,
  rawan_total: 17,
  tidak_rawan_total: 24
}
```

### Get Yearly Statistics
```
GET /api/statistics/yearly
Response: [
  { tahun: 2021, sangat_rawan: 12, rawan: 18, tidak_rawan: 25 },
  { tahun: 2022, sangat_rawan: 15, rawan: 16, tidak_rawan: 24 }
]
```

### Get Kelurahan Data
```
GET /api/kelurahan?tahun=2024
Response: [
  {
    alternatif_id: 1,
    nama_kelurahan: "Kelurahan A",
    koordinat_lat: -6.2088,
    koordinat_lng: 106.8456,
    status: "Sangat Rawan"
  }
]
```

## 🎯 Next Steps

1. ✅ Install Node.js
2. ✅ Run `npm install` di folder dashboard-react
3. ✅ Start XAMPP (Apache + MySQL)
4. ✅ Run `npm run dev`
5. ✅ Open http://localhost:3000
6. 🎉 Enjoy your modern dashboard!

## 📚 Tech Stack

- **Frontend:** React 18, TypeScript, Vite
- **Styling:** Tailwind CSS
- **Animations:** Framer Motion
- **Maps:** Leaflet.js
- **Charts:** Chart.js
- **State:** Zustand
- **HTTP:** Axios
- **Backend:** PHP CodeIgniter 3
- **Database:** MySQL

## 🌟 Key Highlights

✨ **Yearly Statistics Section** follows EXACT specifications:
- Year badges dengan Poppins 28px font
- Text dan numbers **CENTER aligned** dengan icons
- Perfect spacing (32px, 48px, 24px)
- Smooth hover effects dan transitions

## 📞 Support

If you encounter issues:
1. Check browser console (F12)
2. Check network tab untuk API responses
3. Check CodeIgniter logs: `application/logs/`
4. Verify database connection

---

**Created with ❤️ for Modern Web Development**
