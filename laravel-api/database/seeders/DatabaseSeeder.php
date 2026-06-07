<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Category, Supplier, Product, Customer, Transaction, TransactionItem, TransactionPayment, Rental, RentalItem, Service, Promotion, StockMovement, PointTransaction};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Users ───────────────────────────────────────────────
        $admin  = User::create(['name'=>'Admin Summit','email'=>'admin@summit.id','password'=>Hash::make('password'),'role'=>'admin','phone'=>'081234567890','is_active'=>true]);
        $kasir1 = User::create(['name'=>'Budi Santoso','email'=>'budi@summit.id','password'=>Hash::make('password'),'role'=>'kasir','phone'=>'081234567891','is_active'=>true]);
        $kasir2 = User::create(['name'=>'Sari Dewi','email'=>'sari@summit.id','password'=>Hash::make('password'),'role'=>'kasir','phone'=>'081234567892','is_active'=>true]);
        $gudang = User::create(['name'=>'Eko Prasetyo','email'=>'eko@summit.id','password'=>Hash::make('password'),'role'=>'gudang','phone'=>'081234567893','is_active'=>true]);
        $owner  = User::create(['name'=>'Pak Hendra','email'=>'owner@summit.id','password'=>Hash::make('password'),'role'=>'owner','phone'=>'081234567894','is_active'=>true]);

        // ─── Categories ──────────────────────────────────────────
        $catTenda   = Category::create(['name'=>'Tenda','slug'=>'tenda','icon'=>'ti-tent','description'=>'Tenda camping berbagai ukuran','is_active'=>true]);
        $catCarrier = Category::create(['name'=>'Carrier & Tas','slug'=>'carrier-tas','icon'=>'ti-backpack','description'=>'Carrier dan tas gunung','is_active'=>true]);
        $catSepatu  = Category::create(['name'=>'Sepatu Gunung','slug'=>'sepatu-gunung','icon'=>'ti-shoe','description'=>'Sepatu trekking dan hiking','is_active'=>true]);
        $catJaket   = Category::create(['name'=>'Jaket & Pakaian','slug'=>'jaket-pakaian','icon'=>'ti-shirt','description'=>'Jaket outdoor dan pakaian teknis','is_active'=>true]);
        $catAlat    = Category::create(['name'=>'Peralatan','slug'=>'peralatan','icon'=>'ti-tools','description'=>'Kompas, headlamp, trekking pole','is_active'=>true]);
        $catSleeping= Category::create(['name'=>'Sleeping Bag','slug'=>'sleeping-bag','icon'=>'ti-moon','description'=>'Sleeping bag dan matras','is_active'=>true]);
        $catMasak   = Category::create(['name'=>'Peralatan Masak','slug'=>'peralatan-masak','icon'=>'ti-flame','description'=>'Kompor, nesting, dan peralatan masak','is_active'=>true]);
        $catAkses   = Category::create(['name'=>'Aksesoris','slug'=>'aksesoris','icon'=>'ti-star','description'=>'Aksesoris dan perlengkapan tambahan','is_active'=>true]);

        // ─── Suppliers ───────────────────────────────────────────
        $sup1 = Supplier::create(['code'=>'SUP-0001','name'=>'PT Consina Indonesia','contact_person'=>'Bapak Dono','phone'=>'021-5551001','email'=>'order@consina.id','address'=>'Jl. Industri No.5, Bandung','city'=>'Bandung','bank_name'=>'BCA','bank_account'=>'1234567890','bank_holder'=>'PT Consina Indonesia','payment_terms'=>30,'is_active'=>true]);
        $sup2 = Supplier::create(['code'=>'SUP-0002','name'=>'PT Eiger Adventure','contact_person'=>'Ibu Rina','phone'=>'022-5551002','email'=>'wholesale@eiger.id','address'=>'Jl. Soekarno Hatta No.100, Bandung','city'=>'Bandung','bank_name'=>'Mandiri','bank_account'=>'9876543210','bank_holder'=>'PT Eiger Adventure','payment_terms'=>30,'is_active'=>true]);
        $sup3 = Supplier::create(['code'=>'SUP-0003','name'=>'CV Rei Outdoor','contact_person'=>'Pak Bambang','phone'=>'021-5551003','email'=>'sales@rei-outdoor.co.id','address'=>'Jl. Gatot Subroto No.88, Jakarta','city'=>'Jakarta','bank_name'=>'BNI','bank_account'=>'1122334455','bank_holder'=>'CV Rei Outdoor','payment_terms'=>14,'is_active'=>true]);
        $sup4 = Supplier::create(['code'=>'SUP-0004','name'=>'Toko Outdoor Malang','contact_person'=>'Pak Slamet','phone'=>'0341-5551004','email'=>'order@outdoor-mlg.id','address'=>'Jl. Soekarno Hatta No.20, Malang','city'=>'Malang','bank_name'=>'BRI','bank_account'=>'5566778899','bank_holder'=>'Toko Outdoor Malang','payment_terms'=>14,'is_active'=>true]);

        // ─── Products ────────────────────────────────────────────
        $products = [
            // Tenda
            ['code'=>'PRD-001','barcode'=>'8991234000001','name'=>'Tenda Dome 2P Consina','category_id'=>$catTenda->id,'supplier_id'=>$sup1->id,'brand'=>'Consina','unit'=>'pcs','cost_price'=>450000,'sell_price'=>680000,'member_price'=>650000,'rental_price_day'=>50000,'stock'=>15,'stock_min'=>3,'is_rentable'=>true,'warranty_months'=>12,'specs'=>['capacity'=>'2 orang','weight'=>'2.1 kg','material'=>'Polyester 190T','waterproof'=>'2000mm']],
            ['code'=>'PRD-002','barcode'=>'8991234000002','name'=>'Tenda Ultralight 1P','category_id'=>$catTenda->id,'supplier_id'=>$sup3->id,'brand'=>'REI','unit'=>'pcs','cost_price'=>850000,'sell_price'=>1250000,'member_price'=>1200000,'rental_price_day'=>75000,'stock'=>8,'stock_min'=>2,'is_rentable'=>true,'warranty_months'=>12,'specs'=>['capacity'=>'1 orang','weight'=>'1.2 kg','material'=>'Nylon','waterproof'=>'3000mm']],
            ['code'=>'PRD-003','barcode'=>'8991234000003','name'=>'Tenda Camping 4P Family','category_id'=>$catTenda->id,'supplier_id'=>$sup1->id,'brand'=>'Consina','unit'=>'pcs','cost_price'=>900000,'sell_price'=>1450000,'member_price'=>1380000,'rental_price_day'=>100000,'stock'=>5,'stock_min'=>2,'is_rentable'=>true,'warranty_months'=>12,'specs'=>['capacity'=>'4 orang','weight'=>'4.5 kg','material'=>'Polyester','waterproof'=>'2500mm']],
            // Carrier
            ['code'=>'PRD-004','barcode'=>'8991234000004','name'=>'Carrier Eiger 60L Storm','category_id'=>$catCarrier->id,'supplier_id'=>$sup2->id,'brand'=>'Eiger','unit'=>'pcs','cost_price'=>650000,'sell_price'=>950000,'member_price'=>900000,'rental_price_day'=>35000,'stock'=>20,'stock_min'=>5,'is_rentable'=>true,'warranty_months'=>24,'specs'=>['capacity'=>'60L','weight'=>'1.8 kg','back_system'=>'Airflow','material'=>'Cordura']],
            ['code'=>'PRD-005','barcode'=>'8991234000005','name'=>'Carrier Consina 50L','category_id'=>$catCarrier->id,'supplier_id'=>$sup1->id,'brand'=>'Consina','unit'=>'pcs','cost_price'=>400000,'sell_price'=>620000,'member_price'=>590000,'rental_price_day'=>30000,'stock'=>18,'stock_min'=>5,'is_rentable'=>true,'warranty_months'=>12,'specs'=>['capacity'=>'50L','weight'=>'1.5 kg','material'=>'600D Polyester']],
            ['code'=>'PRD-006','barcode'=>'8991234000006','name'=>'Daypack 30L Eiger','category_id'=>$catCarrier->id,'supplier_id'=>$sup2->id,'brand'=>'Eiger','unit'=>'pcs','cost_price'=>250000,'sell_price'=>380000,'member_price'=>360000,'rental_price_day'=>20000,'stock'=>25,'stock_min'=>5,'is_rentable'=>false,'warranty_months'=>12,'specs'=>['capacity'=>'30L','weight'=>'0.9 kg']],
            // Sepatu
            ['code'=>'PRD-007','barcode'=>'8991234000007','name'=>'Sepatu Hiking Consina Bromo','category_id'=>$catSepatu->id,'supplier_id'=>$sup1->id,'brand'=>'Consina','unit'=>'pcs','cost_price'=>350000,'sell_price'=>520000,'member_price'=>495000,'rental_price_day'=>null,'stock'=>30,'stock_min'=>8,'is_rentable'=>false,'warranty_months'=>6,'specs'=>['sole'=>'Vibram','waterproof'=>'Gore-Tex','ankle'=>'Mid-cut']],
            ['code'=>'PRD-008','barcode'=>'8991234000008','name'=>'Sepatu Trail Running Eiger','category_id'=>$catSepatu->id,'supplier_id'=>$sup2->id,'brand'=>'Eiger','unit'=>'pcs','cost_price'=>420000,'sell_price'=>650000,'member_price'=>620000,'rental_price_day'=>null,'stock'=>22,'stock_min'=>6,'is_rentable'=>false,'warranty_months'=>6,'specs'=>['sole'=>'Eiger Trail','type'=>'Low-cut','weight'=>'0.45 kg']],
            // Jaket
            ['code'=>'PRD-009','barcode'=>'8991234000009','name'=>'Jaket Windbreaker Eiger','category_id'=>$catJaket->id,'supplier_id'=>$sup2->id,'brand'=>'Eiger','unit'=>'pcs','cost_price'=>280000,'sell_price'=>420000,'member_price'=>399000,'rental_price_day'=>null,'stock'=>35,'stock_min'=>8,'is_rentable'=>false,'warranty_months'=>0,'specs'=>['material'=>'Nylon Ripstop','waterproof'=>'1000mm','packable'=>true]],
            ['code'=>'PRD-010','barcode'=>'8991234000010','name'=>'Jaket Fleece Polar Consina','category_id'=>$catJaket->id,'supplier_id'=>$sup1->id,'brand'=>'Consina','unit'=>'pcs','cost_price'=>180000,'sell_price'=>280000,'member_price'=>265000,'rental_price_day'=>null,'stock'=>40,'stock_min'=>10,'is_rentable'=>false,'warranty_months'=>0,'specs'=>['material'=>'Polar Fleece 300g','warmth'=>'High']],
            // Alat
            ['code'=>'PRD-011','barcode'=>'8991234000011','name'=>'Headlamp LED 300 Lumen','category_id'=>$catAlat->id,'supplier_id'=>$sup3->id,'brand'=>'REI','unit'=>'pcs','cost_price'=>85000,'sell_price'=>130000,'member_price'=>125000,'rental_price_day'=>10000,'stock'=>50,'stock_min'=>10,'is_rentable'=>true,'warranty_months'=>12,'specs'=>['lumens'=>300,'battery'=>'AAA x3','waterproof'=>'IPX4','modes'=>'3']],
            ['code'=>'PRD-012','barcode'=>'8991234000012','name'=>'Kompas Silva Ranger','category_id'=>$catAlat->id,'supplier_id'=>$sup3->id,'brand'=>'Silva','unit'=>'pcs','cost_price'=>120000,'sell_price'=>185000,'member_price'=>175000,'rental_price_day'=>null,'stock'=>25,'stock_min'=>5,'is_rentable'=>false,'warranty_months'=>24,'specs'=>['type'=>'Baseplate','declination'=>'Adjustable']],
            ['code'=>'PRD-013','barcode'=>'8991234000013','name'=>'Trekking Pole Aluminum','category_id'=>$catAlat->id,'supplier_id'=>$sup1->id,'brand'=>'Consina','unit'=>'pasang','cost_price'=>150000,'sell_price'=>230000,'member_price'=>219000,'rental_price_day'=>15000,'stock'=>20,'stock_min'=>5,'is_rentable'=>true,'warranty_months'=>6,'specs'=>['material'=>'Aluminum 7075','weight'=>'0.56 kg/pasang','length'=>'65-135cm']],
            // Sleeping Bag
            ['code'=>'PRD-014','barcode'=>'8991234000014','name'=>'Sleeping Bag -5°C Consina','category_id'=>$catSleeping->id,'supplier_id'=>$sup1->id,'brand'=>'Consina','unit'=>'pcs','cost_price'=>280000,'sell_price'=>420000,'member_price'=>399000,'rental_price_day'=>25000,'stock'=>18,'stock_min'=>4,'is_rentable'=>true,'warranty_months'=>12,'specs'=>['temperature'=>'-5°C','fill'=>'Hollow Fiber','weight'=>'1.1 kg','packing'=>'Compression']],
            ['code'=>'PRD-015','barcode'=>'8991234000015','name'=>'Matras Sleeping Pad EVA','category_id'=>$catSleeping->id,'supplier_id'=>$sup4->id,'brand'=>'Generic','unit'=>'pcs','cost_price'=>45000,'sell_price'=>75000,'member_price'=>70000,'rental_price_day'=>8000,'stock'=>30,'stock_min'=>8,'is_rentable'=>true,'warranty_months'=>0,'specs'=>['material'=>'EVA Foam','thickness'=>'1.2cm','weight'=>'0.35 kg']],
            // Masak
            ['code'=>'PRD-016','barcode'=>'8991234000016','name'=>'Kompor Gas Portable','category_id'=>$catMasak->id,'supplier_id'=>$sup3->id,'brand'=>'REI','unit'=>'pcs','cost_price'=>95000,'sell_price'=>145000,'member_price'=>138000,'rental_price_day'=>15000,'stock'=>28,'stock_min'=>6,'is_rentable'=>true,'warranty_months'=>12,'specs'=>['fuel'=>'Butane','BTU'=>8000,'weight'=>'0.31 kg','boilTime'=>'3.5 min/1L']],
            ['code'=>'PRD-017','barcode'=>'8991234000017','name'=>'Nesting Aluminium 3 Pcs','category_id'=>$catMasak->id,'supplier_id'=>$sup4->id,'brand'=>'Generic','unit'=>'set','cost_price'=>65000,'sell_price'=>98000,'member_price'=>93000,'rental_price_day'=>10000,'stock'=>35,'stock_min'=>8,'is_rentable'=>true,'warranty_months'=>0,'specs'=>['pieces'=>3,'material'=>'Aluminum','capacity'=>'0.8L / 1.1L / 1.4L']],
            // Aksesoris
            ['code'=>'PRD-018','barcode'=>'8991234000018','name'=>'Rain Cover Carrier 60L','category_id'=>$catAkses->id,'supplier_id'=>$sup2->id,'brand'=>'Eiger','unit'=>'pcs','cost_price'=>55000,'sell_price'=>85000,'member_price'=>80000,'rental_price_day'=>null,'stock'=>40,'stock_min'=>10,'is_rentable'=>false,'warranty_months'=>0,'specs'=>['for_size'=>'50-65L','material'=>'Polyurethane','waterproof'=>'3000mm']],
            ['code'=>'PRD-019','barcode'=>'8991234000019','name'=>'Botol Minum Hydration 1L','category_id'=>$catAkses->id,'supplier_id'=>$sup3->id,'brand'=>'REI','unit'=>'pcs','cost_price'=>48000,'sell_price'=>75000,'member_price'=>72000,'rental_price_day'=>null,'stock'=>60,'stock_min'=>15,'is_rentable'=>false,'warranty_months'=>0,'specs'=>['capacity'=>'1000ml','material'=>'BPA Free Tritan','weight'=>'0.14 kg']],
            ['code'=>'PRD-020','barcode'=>'8991234000020','name'=>'Gas Kaleng 220g','category_id'=>$catMasak->id,'supplier_id'=>$sup4->id,'brand'=>'Kovea','unit'=>'pcs','cost_price'=>28000,'sell_price'=>42000,'member_price'=>40000,'rental_price_day'=>null,'stock'=>100,'stock_min'=>30,'is_rentable'=>false,'warranty_months'=>0,'specs'=>['capacity'=>'220g','type'=>'Butane/Propane Mix']],
        ];

        foreach ($products as $p) {
            $specs = $p['specs'];
            unset($p['specs']);
            $product = Product::create(array_merge($p, ['specs'=>$specs, 'is_active'=>true]));
            // Initial stock movement
            StockMovement::create(['product_id'=>$product->id,'type'=>'in','qty'=>$product->stock,'stock_before'=>0,'stock_after'=>$product->stock,'user_id'=>$gudang->id,'notes'=>'Stok awal sistem']);
        }

        // ─── Customers ───────────────────────────────────────────
        $customers = [
            ['member_code'=>'MBR-001','name'=>'Rizki Pratama','phone'=>'08111000001','email'=>'rizki@email.com','tier'=>'gold','points'=>1250,'total_spend'=>5800000,'experience_level'=>'expert','shoe_size'=>'42','carrier_size'=>'60L','mountains_climbed'=>['Semeru','Rinjani','Merbabu','Sindoro'],'joined_at'=>now()->subYear()],
            ['member_code'=>'MBR-002','name'=>'Anisa Rahmawati','phone'=>'08111000002','email'=>'anisa@email.com','tier'=>'silver','points'=>450,'total_spend'=>1800000,'experience_level'=>'intermediate','shoe_size'=>'38','carrier_size'=>'50L','mountains_climbed'=>['Merbabu','Sindoro'],'joined_at'=>now()->subMonths(8)],
            ['member_code'=>'MBR-003','name'=>'Dimas Setiawan','phone'=>'08111000003','email'=>'dimas@email.com','tier'=>'platinum','points'=>3200,'total_spend'=>12500000,'experience_level'=>'expert','shoe_size'=>'43','carrier_size'=>'70L','mountains_climbed'=>['Semeru','Rinjani','Kerinci','Carstensz'],'joined_at'=>now()->subYears(2)],
            ['member_code'=>'MBR-004','name'=>'Putri Handayani','phone'=>'08111000004','email'=>'putri@email.com','tier'=>'bronze','points'=>120,'total_spend'=>480000,'experience_level'=>'beginner','shoe_size'=>'37','carrier_size'=>'30L','mountains_climbed'=>['Merbabu'],'joined_at'=>now()->subMonths(3)],
            ['member_code'=>'MBR-005','name'=>'Agus Firmansyah','phone'=>'08111000005','email'=>'agus@email.com','tier'=>'gold','points'=>980,'total_spend'=>4200000,'experience_level'=>'expert','shoe_size'=>'41','carrier_size'=>'60L','mountains_climbed'=>['Semeru','Rinjani','Merapi'],'joined_at'=>now()->subMonths(14)],
            ['member_code'=>'MBR-006','name'=>'Lestari Wulandari','phone'=>'08111000006','email'=>'lestari@email.com','tier'=>'bronze','points'=>80,'total_spend'=>320000,'experience_level'=>'beginner','shoe_size'=>'38','carrier_size'=>'30L','mountains_climbed'=>[],'joined_at'=>now()->subMonths(1)],
            ['member_code'=>'MBR-007','name'=>'Bayu Nugroho','phone'=>'08111000007','email'=>'bayu@email.com','tier'=>'silver','points'=>520,'total_spend'=>2100000,'experience_level'=>'intermediate','shoe_size'=>'43','carrier_size'=>'50L','mountains_climbed'=>['Sindoro','Sumbing','Merapi'],'joined_at'=>now()->subMonths(10)],
        ];
        foreach ($customers as $c) Customer::create(array_merge($c, ['is_active'=>true, 'gender'=>'male']));

        // ─── Promotions ──────────────────────────────────────────
        Promotion::create(['code'=>'SUMMIT10','name'=>'Diskon 10% Member','type'=>'percentage','value'=>10,'min_purchase'=>100000,'max_discount'=>100000,'member_only'=>true,'start_date'=>now()->subMonth(),'end_date'=>now()->addMonths(3),'is_active'=>true,'description'=>'Diskon 10% khusus member terdaftar']);
        Promotion::create(['code'=>'NEWBIE50K','name'=>'Voucher Member Baru Rp50K','type'=>'fixed','value'=>50000,'min_purchase'=>200000,'member_only'=>true,'start_date'=>now()->subMonth(),'end_date'=>now()->addMonth(),'is_active'=>true,'description'=>'Voucher selamat datang untuk member baru']);
        Promotion::create(['code'=>'SEMERU2024','name'=>'Promo Musim Pendakian','type'=>'percentage','value'=>15,'min_purchase'=>500000,'max_discount'=>200000,'member_only'=>false,'start_date'=>now()->subWeek(),'end_date'=>now()->addMonths(2),'is_active'=>true,'description'=>'Promo musim pendakian akhir tahun']);

        // ─── Sample Transactions ─────────────────────────────────
        $productList = Product::all()->keyBy('id');
        $customerList = Customer::all();

        for ($i = 1; $i <= 30; $i++) {
            $customer  = $customerList->random();
            $trxDate   = now()->subDays(rand(0, 30));
            $kasir     = rand(0,1) ? $kasir1 : $kasir2;
            $items     = $productList->random(rand(1, 3));
            $subtotal  = 0;
            $trxItems  = [];
            foreach ($items as $product) {
                $qty      = rand(1, 3);
                $price    = $product->sell_price;
                $sub      = $price * $qty;
                $subtotal += $sub;
                $trxItems[] = ['product'=>$product,'qty'=>$qty,'price'=>$price,'sub'=>$sub];
            }
            $total = $subtotal;
            $trx = Transaction::create(['invoice_number'=>'INV-'.str_pad($i,6,'0',STR_PAD_LEFT),'type'=>'sale','status'=>'paid','customer_id'=>$customer->id,'user_id'=>$kasir->id,'subtotal'=>$subtotal,'discount_amount'=>0,'tax_amount'=>0,'total'=>$total,'paid_amount'=>$total,'change_amount'=>0,'points_earned'=>(int)($total/10000),'points_used'=>0,'paid_at'=>$trxDate,'created_at'=>$trxDate,'updated_at'=>$trxDate]);
            foreach ($trxItems as $ti) {
                TransactionItem::create(['transaction_id'=>$trx->id,'product_id'=>$ti['product']->id,'product_name'=>$ti['product']->name,'unit_price'=>$ti['price'],'cost_price'=>$ti['product']->cost_price,'qty'=>$ti['qty'],'discount'=>0,'subtotal'=>$ti['sub']]);
            }
            TransactionPayment::create(['transaction_id'=>$trx->id,'method'=>['cash','qris','debit'][rand(0,2)],'amount'=>$total]);
        }

        // ─── Sample Rentals ──────────────────────────────────────
        $rentableProducts = Product::where('is_rentable', true)->get();
        $customer1 = Customer::first();
        $customer2 = Customer::skip(2)->first();

        $rental1 = Rental::create(['rental_number'=>'RNT-001','customer_id'=>$customer1->id,'user_id'=>$kasir1->id,'status'=>'active','start_date'=>today()->subDays(2),'expected_return_date'=>today()->addDays(3),'total_price'=>300000,'deposit'=>200000]);
        $rp1 = $rentableProducts->where('category_id', $catTenda->id)->first();
        RentalItem::create(['rental_id'=>$rental1->id,'product_id'=>$rp1->id,'product_name'=>$rp1->name,'qty'=>1,'price_per_day'=>$rp1->rental_price_day,'days'=>5,'subtotal'=>$rp1->rental_price_day*5,'condition_out'=>'good']);

        $rental2 = Rental::create(['rental_number'=>'RNT-002','customer_id'=>$customer2->id,'user_id'=>$kasir2->id,'status'=>'overdue','start_date'=>today()->subDays(7),'expected_return_date'=>today()->subDays(2),'total_price'=>175000,'deposit'=>150000]);
        $rp2 = $rentableProducts->where('category_id', $catCarrier->id)->first();
        RentalItem::create(['rental_id'=>$rental2->id,'product_id'=>$rp2->id,'product_name'=>$rp2->name,'qty'=>1,'price_per_day'=>$rp2->rental_price_day,'days'=>5,'subtotal'=>$rp2->rental_price_day*5,'condition_out'=>'good']);

        // ─── Sample Services ──────────────────────────────────────
        Service::create(['service_number'=>'SRV-001','customer_id'=>$customer1->id,'user_id'=>$kasir1->id,'technician_id'=>$gudang->id,'status'=>'in_progress','item_name'=>'Carrier Eiger 60L','item_brand'=>'Eiger','complaint'=>'Tali bahu putus dan jahitan sobek di bagian bawah','diagnosis'=>'Tali bahu perlu diganti, jahitan perlu diperbaiki','estimated_cost'=>150000,'estimated_done_date'=>today()->addDays(3)]);
        Service::create(['service_number'=>'SRV-002','customer_id'=>$customer2->id,'user_id'=>$kasir2->id,'status'=>'received','item_name'=>'Sepatu Hiking Consina','item_brand'=>'Consina','complaint'=>'Sol sepatu mulai lepas di bagian depan','diagnosis'=>null,'estimated_cost'=>80000,'estimated_done_date'=>today()->addDays(5)]);
        Service::create(['service_number'=>'SRV-003','customer_id'=>null,'user_id'=>$kasir1->id,'technician_id'=>$gudang->id,'status'=>'done','item_name'=>'Tenda Dome 3P','item_brand'=>'Unknown','complaint'=>'Ritsleting tenda macet','diagnosis'=>'Ritsleting aus, perlu penggantian','action_taken'=>'Ritsleting diganti dengan yang baru','estimated_cost'=>120000,'final_cost'=>120000,'actual_done_date'=>today()]);

        $this->command->info('✅ Summit ERP database seeded successfully!');
        $this->command->info('👤 Login: admin@summit.id / password');
    }
}
