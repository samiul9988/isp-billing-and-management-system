<?php

namespace Database\Seeders;

use App\Models\BandwidthCategory;
use App\Models\BandwidthItem;
use App\Models\BandwidthUpstream;
use App\Models\Bill;
use App\Models\Customer;
use App\Models\DealStage;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\IpPool;
use App\Models\Lead;
use App\Models\MikrotikRouter;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\PopArea;
use App\Models\PopBranch;
use App\Models\PopSubArea;
use App\Models\Product;
use App\Models\ProductBrand;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use App\Models\Shift;
use App\Models\Supplier;
use App\Models\Ticket;
use App\Models\TicketComplainType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->createDepartments();
        $this->createDesignations();
        $this->createShifts();
        $this->createMikrotikRouters();
        $microuter1 = MikrotikRouter::first();
        $microuter2 = MikrotikRouter::skip(1)->first();

        $packages = $this->createPackages($microuter1?->id);
        $popBranches = $this->createPopBranches();
        $areas = $this->createAreas($popBranches);
        $subAreas = $this->createSubAreas($areas);
        $this->createIpPools();
        $paymentMethods = $this->createPaymentMethods();
        $dealStages = $this->createDealStages();
        $complainTypes = $this->createTicketComplainTypes();
        $this->createOlts();
        $customers = $this->createCustomers($packages, $popBranches, $areas, $subAreas);
        $this->createBills($customers);
        $this->createPayments($customers, $paymentMethods, $popBranches);
        $this->createLeads();
        $this->createTickets($customers, $complainTypes, $popBranches, $areas);
        $this->createEmployees();
        $this->createInventoryProducts();
        $this->createSuppliers();
        $this->createBandwidthData();
    }

    private function createDepartments(): void
    {
        $departments = [
            ['name' => 'Technical', 'code' => 'TECH', 'description' => 'Technical support and network operations'],
            ['name' => 'Sales', 'code' => 'SALES', 'description' => 'Sales and marketing department'],
            ['name' => 'Admin', 'code' => 'ADMIN', 'description' => 'Administration and management'],
            ['name' => 'Support', 'code' => 'SUPP', 'description' => 'Customer support and service'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Finance and accounting'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }

    private function createDesignations(): void
    {
        $designations = [
            ['name' => 'Manager', 'department_id' => 2, 'description' => 'Department manager'],
            ['name' => 'Officer', 'department_id' => 1, 'description' => 'General officer'],
            ['name' => 'Technician', 'department_id' => 1, 'description' => 'Field technician'],
            ['name' => 'Sales Rep', 'department_id' => 2, 'description' => 'Sales representative'],
            ['name' => 'Accountant', 'department_id' => 5, 'description' => 'Accounts and finance'],
        ];

        foreach ($designations as $des) {
            Designation::create($des);
        }
    }

    private function createShifts(): void
    {
        $shifts = [
            ['name' => 'Morning', 'start_time' => '08:00:00', 'end_time' => '16:00:00', 'description' => 'Morning shift 8AM to 4PM'],
            ['name' => 'Day', 'start_time' => '10:00:00', 'end_time' => '18:00:00', 'description' => 'Day shift 10AM to 6PM'],
            ['name' => 'Evening', 'start_time' => '14:00:00', 'end_time' => '22:00:00', 'description' => 'Evening shift 2PM to 10PM'],
        ];

        foreach ($shifts as $shift) {
            Shift::create($shift);
        }
    }

    private function createMikrotikRouters(): void
    {
        MikrotikRouter::create([
            'name' => 'Core-Router-01',
            'ip_address' => '103.25.120.1',
            'username' => 'admin',
            'password' => 'changeme123',
            'api_port' => 8728,
            'ssh_port' => 22,
            'status' => 'active',
        ]);

        MikrotikRouter::create([
            'name' => 'Edge-Router-Dhaka',
            'ip_address' => '103.25.121.1',
            'username' => 'admin',
            'password' => 'changeme456',
            'api_port' => 8728,
            'ssh_port' => 22,
            'status' => 'active',
        ]);
    }

    private function createPackages(?int $routerId): array
    {
        $packageData = [
            ['name' => 'Bronze 2Mbps', 'bandwidth_speed' => '2Mbps', 'upload_speed' => '1Mbps', 'download_speed' => '2Mbps', 'price' => 500, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Silver 5Mbps', 'bandwidth_speed' => '5Mbps', 'upload_speed' => '2Mbps', 'download_speed' => '5Mbps', 'price' => 800, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Gold 8Mbps', 'bandwidth_speed' => '8Mbps', 'upload_speed' => '4Mbps', 'download_speed' => '8Mbps', 'price' => 1000, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Platinum 10Mbps', 'bandwidth_speed' => '10Mbps', 'upload_speed' => '5Mbps', 'download_speed' => '10Mbps', 'price' => 1200, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Diamond 15Mbps', 'bandwidth_speed' => '15Mbps', 'upload_speed' => '7Mbps', 'download_speed' => '15Mbps', 'price' => 1500, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Elite 20Mbps', 'bandwidth_speed' => '20Mbps', 'upload_speed' => '10Mbps', 'download_speed' => '20Mbps', 'price' => 2000, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Premium 25Mbps', 'bandwidth_speed' => '25Mbps', 'upload_speed' => '15Mbps', 'download_speed' => '25Mbps', 'price' => 2500, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Ultra 30Mbps', 'bandwidth_speed' => '30Mbps', 'upload_speed' => '20Mbps', 'download_speed' => '30Mbps', 'price' => 3000, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Super 50Mbps', 'bandwidth_speed' => '50Mbps', 'upload_speed' => '30Mbps', 'download_speed' => '50Mbps', 'price' => 5000, 'vat' => 5, 'validity_days' => 30],
            ['name' => 'Mega 100Mbps', 'bandwidth_speed' => '100Mbps', 'upload_speed' => '50Mbps', 'download_speed' => '100Mbps', 'price' => 10000, 'vat' => 5, 'validity_days' => 30],
        ];

        $packages = [];
        foreach ($packageData as $data) {
            $data['router_id'] = $routerId;
            $data['description'] = "{$data['name']} internet package - {$data['bandwidth_speed']} unlimited";
            $packages[] = Package::create($data);
        }

        return $packages;
    }

    private function createPopBranches(): array
    {
        $branches = [
            ['name' => 'Main Branch', 'code' => 'POP-001', 'address' => 'House 12, Road 5, Gulshan-1, Dhaka 1212', 'description' => 'Main POP and head office'],
            ['name' => 'North Zone', 'code' => 'POP-002', 'address' => 'Uttara Sector 7, Dhaka 1230', 'description' => 'Northern coverage zone'],
            ['name' => 'South Zone', 'code' => 'POP-003', 'address' => 'Keraniganj, Dhaka 1310', 'description' => 'Southern coverage zone'],
            ['name' => 'East Zone', 'code' => 'POP-004', 'address' => 'Rampura, Dhaka 1219', 'description' => 'Eastern coverage zone'],
            ['name' => 'West Zone', 'code' => 'POP-005', 'address' => 'Mohammadpur, Dhaka 1207', 'description' => 'Western coverage zone'],
        ];

        $popBranches = [];
        foreach ($branches as $branch) {
            $popBranches[] = PopBranch::create($branch);
        }

        return $popBranches;
    }

    private function createAreas(array $popBranches): array
    {
        $areaMap = [
            0 => [
                ['name' => 'Gulshan', 'code' => 'GUL-01'],
                ['name' => 'Banani', 'code' => 'BAN-01'],
                ['name' => 'Baridhara', 'code' => 'BAR-01'],
            ],
            1 => [
                ['name' => 'Uttara Sector 4', 'code' => 'UTT-04'],
                ['name' => 'Uttara Sector 7', 'code' => 'UTT-07'],
                ['name' => 'Uttara Sector 11', 'code' => 'UTT-11'],
            ],
            2 => [
                ['name' => 'Keraniganj Bazar', 'code' => 'KER-01'],
                ['name' => 'Jinjira', 'code' => 'KER-02'],
                ['name' => 'Zinzira', 'code' => 'KER-03'],
            ],
            3 => [
                ['name' => 'Rampura Bazar', 'code' => 'RAM-01'],
                ['name' => 'Banasree', 'code' => 'RAM-02'],
                ['name' => 'Khilgaon', 'code' => 'KHI-01'],
            ],
            4 => [
                ['name' => 'Mohammadpur Bus Stand', 'code' => 'MOH-01'],
                ['name' => 'Shyamoli', 'code' => 'MOH-02'],
                ['name' => 'Adabor', 'code' => 'MOH-03'],
            ],
        ];

        $allAreas = [];
        foreach ($areaMap as $idx => $areas) {
            foreach ($areas as $area) {
                $area['pop_id'] = $popBranches[$idx]->id;
                $allAreas[] = PopArea::create($area);
            }
        }

        return $allAreas;
    }

    private function createSubAreas(array $areas): array
    {
        $subAreaMap = [];
        for ($i = 0; $i < 15; $i++) {
            $areaId = $areas[$i]->id;
            $subAreaMap[$i] = [
                PopSubArea::create(['area_id' => $areaId, 'name' => "{$areas[$i]->name} Block A", 'code' => "{$areas[$i]->code}A"]),
                PopSubArea::create(['area_id' => $areaId, 'name' => "{$areas[$i]->name} Block B", 'code' => "{$areas[$i]->code}B"]),
            ];
        }

        return $subAreaMap;
    }

    private function createIpPools(): void
    {
        IpPool::create([
            'name' => 'PPPoE-Pool-01',
            'start_ip' => '172.16.0.1',
            'end_ip' => '172.16.0.254',
            'subnet_mask' => '255.255.255.0',
            'gateway' => '172.16.0.1',
            'dns_primary' => '8.8.8.8',
            'dns_secondary' => '8.8.4.4',
        ]);

        IpPool::create([
            'name' => 'PPPoE-Pool-02',
            'start_ip' => '172.16.1.1',
            'end_ip' => '172.16.1.254',
            'subnet_mask' => '255.255.255.0',
            'gateway' => '172.16.1.1',
            'dns_primary' => '8.8.8.8',
            'dns_secondary' => '8.8.4.4',
        ]);

        IpPool::create([
            'name' => 'Hotspot-Pool-01',
            'start_ip' => '10.10.0.1',
            'end_ip' => '10.10.0.254',
            'subnet_mask' => '255.255.255.0',
            'gateway' => '10.10.0.1',
            'dns_primary' => '8.8.8.8',
            'dns_secondary' => '8.8.4.4',
        ]);
    }

    private function createPaymentMethods(): array
    {
        $methods = [
            ['name' => 'Cash', 'description' => 'Cash payment at office or to field agent'],
            ['name' => 'bKash', 'account_number' => '01700000001', 'description' => 'bKash merchant account'],
            ['name' => 'Nagad', 'account_number' => '01700000002', 'description' => 'Nagad merchant account'],
            ['name' => 'Bank Transfer', 'account_number' => '1234567890123', 'description' => 'Dutch Bangla Bank Ltd'],
            ['name' => 'Credit Card', 'description' => 'Visa/MasterCard payment'],
        ];

        $paymentMethods = [];
        foreach ($methods as $method) {
            $paymentMethods[] = PaymentMethod::create($method);
        }

        return $paymentMethods;
    }

    private function createDealStages(): array
    {
        $stages = [
            ['name' => 'New', 'order' => 1, 'color' => '#3498db'],
            ['name' => 'Qualified', 'order' => 2, 'color' => '#2ecc71'],
            ['name' => 'Proposal', 'order' => 3, 'color' => '#f39c12'],
            ['name' => 'Negotiation', 'order' => 4, 'color' => '#e67e22'],
            ['name' => 'Closed Won', 'order' => 5, 'color' => '#27ae60'],
        ];

        $dealStages = [];
        foreach ($stages as $stage) {
            $dealStages[] = DealStage::create($stage);
        }

        return $dealStages;
    }

    private function createTicketComplainTypes(): array
    {
        $types = [
            ['name' => 'Slow Internet', 'description' => 'Internet speed is slower than package'],
            ['name' => 'No Connection', 'description' => 'Complete internet disconnection'],
            ['name' => 'Cable Cut', 'description' => 'Fiber or ethernet cable damage'],
            ['name' => 'Router Issue', 'description' => 'MikroTik or ONU router problem'],
            ['name' => 'Billing Issue', 'description' => 'Payment or billing related complaints'],
        ];

        $complainTypes = [];
        foreach ($types as $type) {
            $complainTypes[] = TicketComplainType::create($type);
        }

        return $complainTypes;
    }

    private function createOlts(): void
    {
        Olt::create([
            'name' => 'OLT-Main-Gulshan',
            'ip_address' => '103.25.120.10',
            'port' => 22,
            'username' => 'admin',
            'password' => 'oltpass123',
            'vendor' => 'C-DATA',
            'model' => 'FD1608S',
            'brand' => 'C-DATA',
            'serial_number' => 'CDATA-FD1608-001',
            'firmware_version' => '2.1.0',
            'protocol' => 'telnet',
            'location' => 'Main POP Gulshan, Server Room',
            'description' => 'Main OLT for Gulshan area, 8 PON ports',
        ]);

        Olt::create([
            'name' => 'OLT-Uttara-01',
            'ip_address' => '103.25.121.10',
            'port' => 22,
            'username' => 'admin',
            'password' => 'oltpass456',
            'vendor' => 'VSOL',
            'model' => 'V1600D',
            'brand' => 'VSOL',
            'serial_number' => 'VSOL-V1600-001',
            'firmware_version' => '3.0.1',
            'protocol' => 'telnet',
            'location' => 'North Zone POP, Uttara',
            'description' => 'OLT for Uttara zone, 16 PON ports',
        ]);

        Olt::create([
            'name' => 'OLT-Mohammadpur-01',
            'ip_address' => '103.25.122.10',
            'port' => 22,
            'username' => 'admin',
            'password' => 'oltpass789',
            'vendor' => 'C-DATA',
            'model' => 'FD1208S',
            'brand' => 'C-DATA',
            'serial_number' => 'CDATA-FD1208-001',
            'firmware_version' => '2.0.5',
            'protocol' => 'telnet',
            'location' => 'West Zone POP, Mohammadpur',
            'description' => 'OLT for Mohammadpur area, 8 PON ports',
        ]);
    }

    private function createCustomers(array $packages, array $popBranches, array $areas, array $subAreas): array
    {
        $customerFakeData = [
            ['username' => 'customer01', 'fullname' => 'Md. Rafiqul Islam', 'phone' => '01711111111', 'address' => 'House 5, Road 12, Gulshan-1, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer02', 'fullname' => 'Fatema Akhter', 'phone' => '01722222222', 'address' => '27 Banani Road, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer03', 'fullname' => 'Abdul Karim', 'phone' => '01733333333', 'address' => '45 Baridhara DOHS, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer04', 'fullname' => 'Shahinur Rahman', 'phone' => '01744444444', 'address' => 'Uttara Sector 4, Road 3, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer05', 'fullname' => 'Nilufa Yasmin', 'phone' => '01755555555', 'address' => 'Uttara Sector 7, Road 8, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer06', 'fullname' => 'Kamal Hossain', 'phone' => '01766666666', 'address' => 'House 3, Keraniganj Bazar, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer07', 'fullname' => 'Rokeya Begum', 'phone' => '01777777777', 'address' => '12 Jinjira Road, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer08', 'fullname' => 'Jahangir Alam', 'phone' => '01788888888', 'address' => 'Rampura Bazar, Dhaka 1219', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer09', 'fullname' => 'Nasrin Sultana', 'phone' => '01799999999', 'address' => 'Banasree Block C, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer10', 'fullname' => 'Ashraful Haque', 'phone' => '01710101010', 'address' => 'Khilgaon Railgate, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer11', 'fullname' => 'Sharmin Akhter', 'phone' => '01712121212', 'address' => 'Mohammadpur Bus Stand, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer12', 'fullname' => 'Moniruzzaman', 'phone' => '01713131313', 'address' => 'Shyamoli Ring Road, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer13', 'fullname' => 'Farzana Rahman', 'phone' => '01714141414', 'address' => 'Adabor Bazar, Dhaka 1207', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer14', 'fullname' => 'Habibur Rahman', 'phone' => '01715151515', 'address' => 'House 34, Gulshan Avenue, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer15', 'fullname' => 'Ayesha Siddiqua', 'phone' => '01716161616', 'address' => 'Banani Chairman Bari, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer16', 'fullname' => 'Shafiqul Islam', 'phone' => '01717171717', 'address' => 'Uttara Sector 11, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer17', 'fullname' => 'Rabeya Khatun', 'phone' => '01718181818', 'address' => 'Zinzira, Keraniganj, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer18', 'fullname' => 'Tariqul Islam', 'phone' => '01719191919', 'address' => 'Banasree Block D, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer19', 'fullname' => 'Laila Noor', 'phone' => '01720202020', 'address' => 'Mohammadpur Geneva Camp, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Prepaid', 'billing_cycle' => 'monthly'],
            ['username' => 'customer20', 'fullname' => 'Mizanur Rahman', 'phone' => '01721212121', 'address' => 'Adabor Shyamoli, Dhaka', 'connection_type' => 'PPPoE', 'billing_type' => 'Postpaid', 'billing_cycle' => 'monthly'],
        ];

        $customers = [];
        foreach ($customerFakeData as $i => $data) {
            $package = $packages[$i % count($packages)];
            $popIdx = $i % 5;
            $areaIdx = ($popIdx * 3) + ($i % 3);
            $subAreaIdx = $areaIdx;

            $connectedAt = now()->subDays(rand(30, 365));
            $expiresAt = (clone $connectedAt)->addDays(30);

            $customers[] = Customer::create([
                'username' => $data['username'],
                'fullname' => $data['fullname'],
                'phone' => $data['phone'],
                'email' => $data['username'] . '@gmail.com',
                'nid' => '123456789' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'address' => $data['address'],
                'lat' => 23.7500 + (mt_rand(-500, 500) / 10000),
                'lng' => 90.3900 + (mt_rand(-500, 500) / 10000),
                'pop_id' => $popBranches[$popIdx]->id,
                'area_id' => $areas[$areaIdx]->id,
                'sub_area_id' => $subAreas[$subAreaIdx][0]->id,
                'package_id' => $package->id,
                'connection_type' => $data['connection_type'],
                'billing_type' => $data['billing_type'],
                'billing_cycle' => $data['billing_cycle'],
                'amount' => $package->price,
                'con_charge' => rand(500, 2000),
                'liabilities' => 0,
                'auto_recharge' => rand(0, 1),
                'status' => $i < 18 ? 'active' : 'inactive',
                'expires_at' => $expiresAt,
                'connected_at' => $connectedAt,
                'remarks' => null,
            ]);
        }

        return $customers;
    }

    private function createBills(array $customers): void
    {
        $months = ['January 2026', 'February 2026', 'March 2026', 'April 2026', 'May 2026', 'June 2026', 'July 2026'];

        for ($i = 0; $i < 30; $i++) {
            $customer = $customers[$i % count($customers)];
            $month = $months[array_rand($months)];
            $packageAmount = $customer->amount ?? 1000;
            $vat = round($packageAmount * 0.05, 2);
            $discount = rand(0, 1) ? round($packageAmount * 0.05, 2) : 0;
            $totalAmount = $packageAmount + $vat - $discount;
            $billingDate = now()->subDays(rand(1, 180));
            $dueDate = (clone $billingDate)->addDays(10);

            $paid = rand(0, 1);
            $paidAmount = $paid ? $totalAmount : (rand(0, 1) ? round($totalAmount * rand(30, 70) / 100, 2) : 0);
            $dueAmount = $totalAmount - $paidAmount;
            $paymentStatus = $paidAmount >= $totalAmount ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

            Bill::create([
                'customer_id' => $customer->id,
                'invoice_no' => 'INV-' . date('Ymd') . '-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'month' => $month,
                'package_amount' => $packageAmount,
                'vat' => $vat,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'billing_date' => $billingDate,
                'due_date' => $dueDate,
                'payment_status' => $paymentStatus,
                'type' => 'monthly',
                'remarks' => null,
            ]);
        }
    }

    private function createPayments(array $customers, array $paymentMethods, array $popBranches): void
    {
        $admin = User::where('email', 'admin@isp.com')->first();

        $bills = Bill::where('payment_status', '!=', 'unpaid')->take(20)->get();

        foreach ($bills as $i => $bill) {
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            $popBranch = $popBranches[array_rand($popBranches)];

            Payment::create([
                'customer_id' => $bill->customer_id,
                'bill_id' => $bill->id,
                'payment_method_id' => $paymentMethod->id,
                'pop_id' => $popBranch->id,
                'collected_by' => $admin?->id,
                'invoice_no' => 'PAY-' . date('Ymd') . '-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'amount' => $bill->paid_amount,
                'discount' => $bill->discount,
                'collection_date' => $bill->billing_date,
                'month' => $bill->month,
                'type' => 'bill_payment',
                'remarks' => 'Payment collected for ' . $bill->month,
            ]);
        }
    }

    private function createLeads(): void
    {
        $admin = User::where('email', 'admin@isp.com')->first();

        $leadData = [
            ['full_name' => 'Tanvir Ahmed', 'phone' => '01730101010', 'address' => 'Dhanmondi, Dhaka', 'service_interest' => 'Internet', 'source' => 'Website', 'status' => 'new', 'interest_level' => 'high'],
            ['full_name' => 'Sadia Afrin', 'phone' => '01730202020', 'address' => 'Mirpur, Dhaka', 'service_interest' => 'Internet + IPTV', 'source' => 'Facebook', 'status' => 'contacted', 'interest_level' => 'medium'],
            ['full_name' => 'Rashed Khan', 'phone' => '01730303030', 'address' => 'Bashundhara, Dhaka', 'service_interest' => 'Corporate Internet', 'source' => 'Referral', 'status' => 'new', 'interest_level' => 'high'],
            ['full_name' => 'Nusrat Jahan', 'phone' => '01730404040', 'address' => 'Lalmatia, Dhaka', 'service_interest' => 'Internet', 'source' => 'Google Ads', 'status' => 'qualified', 'interest_level' => 'medium'],
            ['full_name' => 'Imran Hasan', 'phone' => '01730505050', 'address' => 'Wari, Dhaka', 'service_interest' => 'Internet + Hotspot', 'source' => 'Walk-in', 'status' => 'new', 'interest_level' => 'low'],
            ['full_name' => 'Shahidul Islam', 'phone' => '01730606060', 'address' => 'Jatrabari, Dhaka', 'service_interest' => 'Internet', 'source' => 'Referral', 'status' => 'contacted', 'interest_level' => 'high'],
            ['full_name' => 'Taslima Akhter', 'phone' => '01730707070', 'address' => 'Pallabi, Dhaka', 'service_interest' => 'Internet + IPTV', 'source' => 'Facebook', 'status' => 'new', 'interest_level' => 'medium'],
            ['full_name' => 'Karim Uddin', 'phone' => '01730808080', 'address' => 'Demra, Dhaka', 'service_interest' => 'Internet', 'source' => 'Website', 'status' => 'qualified', 'interest_level' => 'high'],
            ['full_name' => 'Morsheda Begum', 'phone' => '01730909090', 'address' => 'Savar, Dhaka', 'service_interest' => 'Internet + Hotspot', 'source' => 'Agent', 'status' => 'new', 'interest_level' => 'low'],
            ['full_name' => 'Alamgir Hossain', 'phone' => '01731010101', 'address' => 'Tongi, Gazipur', 'service_interest' => 'Corporate Internet', 'source' => 'Referral', 'status' => 'contacted', 'interest_level' => 'high'],
        ];

        $priorities = ['low', 'medium', 'high'];
        $adminId = $admin?->id;

        foreach ($leadData as $i => $data) {
            Lead::create([
                'full_name' => $data['full_name'],
                'email' => str_replace(' ', '.', strtolower($data['full_name'])) . '@gmail.com',
                'phone' => $data['phone'],
                'address' => $data['address'],
                'service_interest' => $data['service_interest'],
                'source' => $data['source'],
                'campaign_source' => rand(0, 1) ? 'Q3-2026 Campaign' : null,
                'status' => $data['status'],
                'priority' => $data['interest_level'],
                'interest_level' => $data['interest_level'],
                'lead_score' => rand(20, 90),
                'first_contacted_at' => $data['status'] !== 'new' ? now()->subDays(rand(1, 14)) : null,
                'last_contacted_at' => $data['status'] !== 'new' ? now()->subDays(rand(0, 7)) : null,
                'follow_up_required' => rand(0, 1),
                'follow_up_count' => rand(0, 3),
                'estimated_close_date' => now()->addDays(rand(7, 60)),
                'feedback' => null,
                'internal_notes' => 'New lead from ' . $data['source'],
                'assigned_to' => $adminId,
            ]);
        }
    }

    private function createTickets(array $customers, array $complainTypes, array $popBranches, array $areas): void
    {
        $admin = User::where('email', 'admin@isp.com')->first();

        $ticketData = [
            ['issues' => 'Internet speed is very slow, getting only 2Mbps instead of 10Mbps', 'priority' => 'medium', 'status' => 'in_progress'],
            ['issues' => 'No internet connection since last night, all lights on router are off', 'priority' => 'high', 'status' => 'pending'],
            ['issues' => 'Fiber cable damaged due to construction work near my house', 'priority' => 'urgent', 'status' => 'open'],
            ['issues' => 'ONU router keeps restarting every 10 minutes', 'priority' => 'medium', 'status' => 'resolved'],
            ['issues' => 'Wrong amount charged in this months bill', 'priority' => 'low', 'status' => 'closed'],
        ];

        foreach ($ticketData as $i => $data) {
            $customer = $customers[$i];
            $complainType = $complainTypes[$i];

            Ticket::create([
                'ticket_no' => 'TKT-' . date('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'complain_type_id' => $complainType->id,
                'pop_id' => $customer->pop_id,
                'area_id' => $customer->area_id,
                'assigned_to' => $admin?->id,
                'priority' => $data['priority'],
                'status' => $data['status'],
                'issues' => $data['issues'],
                'actual_work' => $data['status'] === 'resolved' ? 'Replaced faulty ONU router with new one' : null,
                'percentage' => $data['status'] === 'closed' ? 100 : ($data['status'] === 'resolved' ? 100 : rand(10, 60)),
                'note' => null,
                'ticket_for' => 'customer',
                'started_at' => now()->subDays(rand(1, 7)),
                'completed_at' => in_array($data['status'], ['resolved', 'closed']) ? now()->subHours(rand(1, 48)) : null,
            ]);
        }
    }

    private function createEmployees(): void
    {
        $departments = Department::all();
        $designations = Designation::all();
        $shifts = Shift::all();

        $employeeData = [
            ['full_name' => 'Md. Sohel Rana', 'email' => 'sohel@isp.com', 'phone' => '01740101010', 'address' => 'Gulshan, Dhaka', 'nid' => '1234567890001', 'salary' => 45000, 'department_idx' => 0, 'designation_idx' => 0, 'shift_idx' => 0],
            ['full_name' => 'Hasibul Islam', 'email' => 'hasibul@isp.com', 'phone' => '01740202020', 'address' => 'Banani, Dhaka', 'nid' => '1234567890002', 'salary' => 35000, 'department_idx' => 0, 'designation_idx' => 2, 'shift_idx' => 1],
            ['full_name' => 'Rubel Mia', 'email' => 'rubel@isp.com', 'phone' => '01740303030', 'address' => 'Mohammadpur, Dhaka', 'nid' => '1234567890003', 'salary' => 25000, 'department_idx' => 0, 'designation_idx' => 2, 'shift_idx' => 2],
            ['full_name' => 'Sharmin Chowdhury', 'email' => 'sharmin@isp.com', 'phone' => '01740404040', 'address' => 'Uttara, Dhaka', 'nid' => '1234567890004', 'salary' => 38000, 'department_idx' => 3, 'designation_idx' => 1, 'shift_idx' => 0],
            ['full_name' => 'Rakib Hasan', 'email' => 'rakib@isp.com', 'phone' => '01740505050', 'address' => 'Rampura, Dhaka', 'nid' => '1234567890005', 'salary' => 50000, 'department_idx' => 4, 'designation_idx' => 4, 'shift_idx' => 0],
        ];

        foreach ($employeeData as $i => $data) {
            Employee::create([
                'user_id' => null,
                'department_id' => $departments[$data['department_idx']]->id,
                'designation_id' => $designations[$data['designation_idx']]->id,
                'shift_id' => $shifts[$data['shift_idx']]->id,
                'employee_id' => 'EMP-' . date('Y') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'nid' => $data['nid'],
                'photo' => null,
                'salary' => $data['salary'],
                'hire_date' => now()->subMonths(rand(3, 24)),
                'status' => 'active',
            ]);
        }
    }

    private function createInventoryProducts(): void
    {
        $category = ProductCategory::create([
            'name' => 'Networking Equipment',
            'code' => 'NET-EQ',
            'description' => 'Network devices and equipment',
        ]);

        $category2 = ProductCategory::create([
            'name' => 'Cables & Connectors',
            'code' => 'CAB-CON',
            'description' => 'Fiber and ethernet cables',
        ]);

        $brand = ProductBrand::create([
            'name' => 'MikroTik',
            'description' => 'MikroTik branded equipment',
        ]);

        $brand2 = ProductBrand::create([
            'name' => 'TP-Link',
            'description' => 'TP-Link networking products',
        ]);

        $brand3 = ProductBrand::create([
            'name' => 'D-Link',
            'description' => 'D-Link networking equipment',
        ]);

        $unit = ProductUnit::create(['name' => 'Piece', 'code' => 'PCS']);
        $unit2 = ProductUnit::create(['name' => 'Meter', 'code' => 'M']);
        $unit3 = ProductUnit::create(['name' => 'Box', 'code' => 'BOX']);

        $products = [
            ['name' => 'MikroTik RB750Gr3', 'sku' => 'MTK-RB750GR3', 'category_id' => $category->id, 'brand_id' => $brand->id, 'unit_id' => $unit->id, 'purchase_price' => 3500, 'sale_price' => 5000, 'quantity' => 50, 'min_quantity' => 5, 'description' => 'MikroTik hEX RB750Gr3 5-port Gigabit Router'],
            ['name' => 'MikroTik RB951Ui-2HnD', 'sku' => 'MTK-RB951UI', 'category_id' => $category->id, 'brand_id' => $brand->id, 'unit_id' => $unit->id, 'purchase_price' => 2800, 'sale_price' => 4000, 'quantity' => 35, 'min_quantity' => 5, 'description' => 'MikroTik RB951Ui-2HnD with WiFi'],
            ['name' => 'TP-Link MC220L', 'sku' => 'TPL-MC220L', 'category_id' => $category->id, 'brand_id' => $brand2->id, 'unit_id' => $unit->id, 'purchase_price' => 1200, 'sale_price' => 1800, 'quantity' => 100, 'min_quantity' => 10, 'description' => 'TP-Link Gigabit Media Converter'],
            ['name' => 'ONU C-DATA FD100', 'sku' => 'CDATA-FD100', 'category_id' => $category->id, 'brand_id' => $brand->id, 'unit_id' => $unit->id, 'purchase_price' => 800, 'sale_price' => 1500, 'quantity' => 200, 'min_quantity' => 20, 'description' => 'C-DATA FD100 GPON ONU'],
            ['name' => 'ONU VSOL V2801', 'sku' => 'VSOL-V2801', 'category_id' => $category->id, 'brand_id' => $brand2->id, 'unit_id' => $unit->id, 'purchase_price' => 900, 'sale_price' => 1600, 'quantity' => 150, 'min_quantity' => 15, 'description' => 'VSOL V2801R GPON ONU'],
            ['name' => 'Cat6 UTP Cable', 'sku' => 'CBL-CAT6-305', 'category_id' => $category2->id, 'brand_id' => $brand3->id, 'unit_id' => $unit3->id, 'purchase_price' => 6500, 'sale_price' => 8500, 'quantity' => 25, 'min_quantity' => 3, 'description' => 'D-Link Cat6 UTP Solid Cable 305m Box'],
            ['name' => 'Fiber Patch Cord SC/APC', 'sku' => 'FBR-SCAPC-3M', 'category_id' => $category2->id, 'brand_id' => $brand2->id, 'unit_id' => $unit->id, 'purchase_price' => 150, 'sale_price' => 300, 'quantity' => 500, 'min_quantity' => 50, 'description' => 'Fiber Optic Patch Cord SC/APC-SC/APC 3 Meter'],
            ['name' => 'RJ45 Connector', 'sku' => 'CON-RJ45-100', 'category_id' => $category2->id, 'brand_id' => $brand3->id, 'unit_id' => $unit3->id, 'purchase_price' => 300, 'sale_price' => 500, 'quantity' => 80, 'min_quantity' => 10, 'description' => 'RJ45 Connector 100pcs Box'],
            ['name' => 'Power Adapter 12V 1A', 'sku' => 'PWR-12V1A', 'category_id' => $category->id, 'brand_id' => $brand2->id, 'unit_id' => $unit->id, 'purchase_price' => 200, 'sale_price' => 400, 'quantity' => 200, 'min_quantity' => 20, 'description' => 'DC 12V 1A Power Adapter'],
            ['name' => 'Fiber Optic Splitter 1:8', 'sku' => 'FBR-SPLT-1-8', 'category_id' => $category2->id, 'brand_id' => $brand->id, 'unit_id' => $unit->id, 'purchase_price' => 500, 'sale_price' => 900, 'quantity' => 60, 'min_quantity' => 5, 'description' => 'PLC Fiber Optic Splitter 1:8 SC/APC'],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, ['store_id' => null]));
        }
    }

    private function createSuppliers(): void
    {
        Supplier::create([
            'name' => 'Md. Kamal Hossain',
            'company' => 'TechZone Bangladesh',
            'phone' => '01750101010',
            'email' => 'info@techzonebd.com',
            'address' => 'Multiplan Centre, Elephant Road, Dhaka',
            'website' => 'www.techzonebd.com',
            'description' => 'Authorized MikroTik and networking equipment distributor',
        ]);

        Supplier::create([
            'name' => 'Md. Sazzadur Rahman',
            'company' => 'Network Solutions Ltd',
            'phone' => '01750202020',
            'email' => 'sales@networksolutionsbd.com',
            'address' => 'Bashundhara City, Panthapath, Dhaka',
            'website' => 'www.networksolutionsbd.com',
            'description' => 'Supplier of fiber optic cables, connectors and accessories',
        ]);

        Supplier::create([
            'name' => 'Md. Ariful Islam',
            'company' => 'Global Tech BD',
            'phone' => '01750303030',
            'email' => 'arif@globaltechbd.com',
            'address' => 'IDB Bhaban, Agargaon, Dhaka',
            'website' => null,
            'description' => 'IT and networking equipment wholesale supplier',
        ]);
    }

    private function createBandwidthData(): void
    {
        $cat1 = BandwidthCategory::create([
            'name' => 'International Bandwidth',
            'description' => 'Global internet upstream bandwidth',
        ]);

        $cat2 = BandwidthCategory::create([
            'name' => 'Local Peering',
            'description' => 'Local IX peering bandwidth',
        ]);

        $cat3 = BandwidthCategory::create([
            'name' => 'CDN/Cache',
            'description' => 'Content delivery and cache bandwidth',
        ]);

        BandwidthItem::create([
            'category_id' => $cat1->id,
            'name' => 'Bharti Airtel Transit',
            'description' => 'International transit via Airtel India',
            'unit' => 'Mbps',
        ]);

        BandwidthItem::create([
            'category_id' => $cat1->id,
            'name' => 'Tata Communications',
            'description' => 'International transit via Tata India',
            'unit' => 'Mbps',
        ]);

        BandwidthItem::create([
            'category_id' => $cat2->id,
            'name' => 'BDIX Peering',
            'description' => 'Bangladesh Internet Exchange peering',
            'unit' => 'Mbps',
        ]);

        BandwidthUpstream::create([
            'name' => 'Summit Communications',
            'company' => 'Summit Communications Ltd',
            'phone' => '02-8834567',
            'email' => 'info@summitcommunications.net',
            'address' => 'Summit Centre, Kawran Bazar, Dhaka',
        ]);

        BandwidthUpstream::create([
            'name' => 'Fiber@Home',
            'company' => 'Fiber@Home Ltd',
            'phone' => '02-9823456',
            'email' => 'info@fiberathome.net',
            'address' => 'F@H Tower, Mohakhali DOHS, Dhaka',
        ]);

        BandwidthUpstream::create([
            'name' => 'aamra networks',
            'company' => 'aamra networks limited',
            'phone' => '02-8831234',
            'email' => 'info@aamranetworks.com',
            'address' => 'aamra Tower, Banani, Dhaka',
        ]);
    }
}
