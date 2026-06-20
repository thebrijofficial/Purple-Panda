<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Purple Panda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <?php if(!empty($data['vite_css'])) echo '<link rel="stylesheet" href="'.$data['vite_css'].'">'; ?>
</head>
<body class="bg-gray-50 text-chocolate font-sans">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md flex flex-col hidden md:flex">
            <div class="h-20 flex items-center px-6 border-b border-gray-100">
                <img src="<?= BASE_URL ?>../public/images/panda_cupcake.png" alt="Logo" class="h-8 w-8 rounded-full mr-3">
                <span class="font-display font-bold text-xl text-primary">Panda Admin</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="#" class="block px-4 py-3 rounded-xl bg-primary text-white font-medium shadow-md">Dashboard</a>
                <a href="#" class="block px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-primary transition font-medium">Orders</a>
                <a href="#" class="block px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-primary transition font-medium">Products</a>
                <a href="#" class="block px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-primary transition font-medium">Customers</a>
                <a href="#" class="block px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-primary transition font-medium">Settings</a>
            </nav>
            <div class="p-4 border-t border-gray-100">
                <a href="<?= BASE_URL ?>" class="block px-4 py-2 text-center rounded-xl border border-primary text-primary hover:bg-primary hover:text-white transition font-medium">View Website</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-y-auto">
            
            <header class="h-20 bg-white shadow-sm flex items-center justify-between px-8">
                <h1 class="text-2xl font-display font-bold text-gray-800">Dashboard Overview</h1>
                <div class="flex items-center gap-4">
                    <span class="bg-purple-100 text-primary px-3 py-1 rounded-full text-sm font-bold">Admin Role</span>
                    <img src="<?= BASE_URL ?>../public/images/panda_waving.png" class="w-10 h-10 rounded-full border-2 border-primary bg-cream">
                </div>
            </header>

            <div class="p-8">
                
                <!-- Metrics -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover-scale">
                        <p class="text-sm text-gray-500 font-medium mb-1">Today's Sales</p>
                        <h3 class="text-3xl font-display font-bold text-primary">$1,240</h3>
                        <p class="text-sm text-green-500 mt-2 font-medium">↑ 12% from yesterday</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover-scale">
                        <p class="text-sm text-gray-500 font-medium mb-1">Active Orders</p>
                        <h3 class="text-3xl font-display font-bold text-primary">42</h3>
                        <p class="text-sm text-gray-400 mt-2 font-medium">15 pending delivery</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover-scale">
                        <p class="text-sm text-gray-500 font-medium mb-1">New Customers</p>
                        <h3 class="text-3xl font-display font-bold text-primary">18</h3>
                        <p class="text-sm text-green-500 mt-2 font-medium">↑ 5% this week</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover-scale">
                        <p class="text-sm text-gray-500 font-medium mb-1">Loyalty Points Issued</p>
                        <h3 class="text-3xl font-display font-bold text-primary">3,450</h3>
                        <p class="text-sm text-gold mt-2 font-medium">Panda Club Active</p>
                    </div>
                </div>

                <!-- Recent Orders Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h2 class="text-lg font-bold font-display text-gray-800">Recent Orders</h2>
                        <button class="text-sm text-primary font-medium">View All</button>
                    </div>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-sm">
                                <th class="px-6 py-3 font-medium">Order ID</th>
                                <th class="px-6 py-3 font-medium">Customer</th>
                                <th class="px-6 py-3 font-medium">Date</th>
                                <th class="px-6 py-3 font-medium">Amount</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">#ORD-9021</td>
                                <td class="px-6 py-4 text-gray-600">Sarah Jenkins</td>
                                <td class="px-6 py-4 text-gray-500">2 mins ago</td>
                                <td class="px-6 py-4 font-medium">$45.50</td>
                                <td class="px-6 py-4"><span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Processing</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">#ORD-9020</td>
                                <td class="px-6 py-4 text-gray-600">Michael Ross</td>
                                <td class="px-6 py-4 text-gray-500">15 mins ago</td>
                                <td class="px-6 py-4 font-medium">$12.00</td>
                                <td class="px-6 py-4"><span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Completed</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">#ORD-9019</td>
                                <td class="px-6 py-4 text-gray-600">Emma Watson</td>
                                <td class="px-6 py-4 text-gray-500">1 hour ago</td>
                                <td class="px-6 py-4 font-medium">$120.00</td>
                                <td class="px-6 py-4"><span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Completed</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

    <?php if(!empty($data['vite_js'])) echo '<script type="module" src="'.$data['vite_js'].'"></script>'; ?>
</body>
</html>
