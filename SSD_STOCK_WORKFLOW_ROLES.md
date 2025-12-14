# SSD Stock Management (Pengurusan Stok SSD) - PP-MS-04
## Role-Based Access Permissions

### 1. KDP (Ketua Daerah Perikanan - Head of District Fisheries)
**Responsibilities**: Request SSD stock, receive stock, manage handovers from fishermen

**Modules/Activities**:
- ✅ Mohon Stok SSD (Request SSD Stock)
- ✅ Terima Stok SSD (KDP) - Receive SSD Stock
- ✅ Terima Penyerahan Nelayan - Receive Fisherman Handover
- ✅ Key In Serahan SSD - Key In Surrendered SSD
- ✅ Key-Out Bulanan ke KCSPT(N) - Monthly Key-Out to KCSPT(N)

---

### 2. KCSPT(N) (Ketua Cawangan Sumber Perikanan Tangkapan Negeri - Head of Capture Fisheries Resources Branch State)
**Responsibilities**: Provide support, manage stock transfers, process monthly data, create disposal lists

**Modules/Activities**:
- ✅ Sokongan Stok SSD - Support SSD Stock Request
- ✅ Terima Stok SSD - Receive SSD Stock from FA(HQ)
- ✅ Serahan Stok ke KDP - Handover Stock to KDP
- ✅ Terima Data Bulanan - Receive Monthly Data
- ✅ Senarai Pelupusan - Disposal List
- ✅ Key-Out Pelupusan - Key-Out Disposal

---

### 3. PPN (Pegawai Perikanan Negeri - State Fisheries Officer)
**Responsibilities**: Confirm SSD disposal

**Modules/Activities**:
- ✅ Pengesahan Pelupusan SSD - Confirm SSD Disposal

---

### 4. FA(HQ) (Pembantu Perikanan HQ - Fisheries Assistant HQ)
**Responsibilities**: Issue SSD stock to PPN

**Modules/Activities**:
- ✅ Serahan Stok SSD ke PPN - SSD Stock Handover to PPN

---

### 5. PPL (Pegawai Perikanan Cawangan Pelesenan HQ - Fisheries Licensing Branch Officer HQ)
**Responsibilities**: Approve SSD stock requests

**Modules/Activities**:
- ✅ Kelulusan Stok SSD - SSD Stock Approval

---

## Workflow Phases

### Phase 1: Mohon & Kelulusan (Request & Approval)
1. KDP requests SSD stock
2. KCSPT(N) provides support
3. PPL approves the request

### Phase 2: Serahan Stok (Stock Handover)
1. FA(HQ) issues SSD stock to PPN
2. KCSPT(N) receives and keys-in stock
3. KCSPT(N) hands over stock to KDP
4. KDP receives stock

### Phase 3: Pengurusan Harian (Daily Management)
1. KDP receives handovers from fishermen
2. KDP keys in surrendered SSD
3. KDP sends monthly data to KCSPT(N)

### Phase 4: Pelupusan (Disposal)
1. KCSPT(N) receives monthly data from KDP
2. KCSPT(N) creates disposal list
3. KCSPT(N) keys-out disposal
4. PPN confirms SSD disposal

---

## Database Seeding Commands

After adding the modules to the seeder, run:
```bash
php artisan db:seed --class=ModuleSeeder
```

To seed specific modules only:
```bash
php artisan tinker
>>> Module::seed('Pengurusan Stok SSD', 'SSD Stock Management', 'ssd-stock-management', '/ssd-stock-management', 'fas fa-boxes', 56, true);
```

---

## Next Steps for Implementation

1. ✅ Module seeder created
2. ⏳ Seed the database with modules
3. ⏳ Create role assignments (assign modules to specific roles)
4. ⏳ Implement controllers for each workflow step
5. ⏳ Create views for each role's activities
6. ⏳ Implement workflow logic and status management
7. ⏳ Add approval/submission tracking
8. ⏳ Implement monthly data processing
9. ⏳ Add disposal list management
10. ⏳ Testing and validation

