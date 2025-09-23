<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Pemasukan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pemasukan']); ?>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="color: var(--blue-dark); font-weight: 600; margin-bottom: 0.5rem;">Income Data</h2>
            <p style="color: #6c757d;">Manage all your income</p>
        </div>
        <button style="background: #28a745; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;" onclick="openModal('addModal')">
            <span>+</span> Add Income
        </button>
    </div>

    <!-- Search & Filter -->
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <input type="text" placeholder="Search income..." style="flex: 1; min-width: 200px; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;" id="searchInput">
                <select id="categoryFilter" style="padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; min-width: 150px;">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->name); ?>"><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div style="display: flex; gap: 0.5rem;">
                    <select id="monthFilter" style="padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">All Months</option>
                        <option value="01">January</option>
                        <option value="02">February</option>
                        <option value="03">March</option>
                        <option value="04">April</option>
                        <option value="05">May</option>
                        <option value="06">June</option>
                        <option value="07">July</option>
                        <option value="08">August</option>
                        <option value="09">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>
                    <input type="number" id="yearFilter" placeholder="Year" min="2000" max="2100" style="padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; width: 100px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid #28a745;">
            <h3 style="color: #6c757d; font-size: 0.9rem; margin-bottom: 0.5rem;">Total Income</h3>
            <p style="font-size: 1.5rem; font-weight: bold; color: #28a745;">$<?php echo e(rtrim(rtrim(number_format($totalIncome, 2, '.', ','), '0'), '.') ?: '0'); ?></p>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid var(--orange);">
            <h3 style="color: #6c757d; font-size: 0.9rem; margin-bottom: 0.5rem;">This Month</h3>
            <p style="font-size: 1.5rem; font-weight: bold; color: var(--orange);">$<?php echo e(rtrim(rtrim(number_format($monthlyIncome, 2, '.', ','), '0'), '.') ?: '0'); ?></p>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid var(--blue-dark);">
            <h3 style="color: #6c757d; font-size: 0.9rem; margin-bottom: 0.5rem;">Average</h3>
            <p style="font-size: 1.5rem; font-weight: bold; color: var(--blue-dark);">$<?php echo e(rtrim(rtrim(number_format($avgIncome, 2, '.', ','), '0'), '.') ?: '0'); ?></p>
        </div>
    </div>

    <!-- Data Table -->
    <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
        <!-- Desktop Table -->
        <div class="desktop-table" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--blue-dark);">Date</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--blue-dark);">Description</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--blue-dark);">Category</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--blue-dark);">Account</th>
                        <th style="padding: 1rem; text-align: right; font-weight: 600; color: var(--blue-dark);">Amount</th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--blue-dark);">Actions</th>
                    </tr>
                </thead>
                <tbody id="incomeTable">
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="border-bottom: 1px solid #f1f3f4;">
                        <td style="padding: 1rem;"><?php echo e($transaction->transaction_date->format('M Y')); ?></td>
                        <td style="padding: 1rem;"><?php echo e($transaction->description); ?></td>
                        <td style="padding: 1rem;">
                            <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                <i class="<?php echo e($transaction->category->icon); ?>"></i> <?php echo e($transaction->category->name); ?>

                            </span>
                        </td>
                        <td style="padding: 1rem; font-size: 0.85rem; color: #6c757d;">
                            <?php echo e($transaction->account ? $transaction->account->code . ' - ' . $transaction->account->name : 'No Account'); ?>

                        </td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600; color: #28a745;">$<?php echo e(rtrim(rtrim(number_format($transaction->amount, 2, '.', ','), '0'), '.') ?: '0'); ?></td>
                        <td style="padding: 1rem; text-align: center;">
                            <button onclick="editTransaction(<?php echo e($transaction->id); ?>, '<?php echo e($transaction->description); ?>', <?php echo e($transaction->amount); ?>, '<?php echo e($transaction->transaction_date->format('Y-m')); ?>', <?php echo e($transaction->category_id); ?>, <?php echo e($transaction->account_id ?? 'null'); ?>)" style="background: var(--orange); color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; margin-right: 0.25rem; cursor: pointer;">Edit</button>
                            <button onclick="showDeleteModal(<?php echo e($transaction->id); ?>)" style="background: #dc3545; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer;">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="padding: 2rem; text-align: center; color: #6c757d;">No income data yet</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Mobile Cards -->
        <div class="mobile-cards" style="display: none; padding: 1rem;">
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="transaction-card" style="background: #f8f9fa; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; border-left: 4px solid #28a745;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
                    <div>
                        <div style="font-weight: 600; color: var(--blue-dark); margin-bottom: 0.25rem;"><?php echo e($transaction->description); ?></div>
                        <div style="font-size: 0.8rem; color: #6c757d;"><?php echo e($transaction->transaction_date->format('M Y')); ?></div>
                    </div>
                    <div style="font-weight: 600; color: #28a745; font-size: 1.1rem;">$<?php echo e(rtrim(rtrim(number_format($transaction->amount, 2, '.', ','), '0'), '.') ?: '0'); ?></div>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem;">
                        <i class="<?php echo e($transaction->category->icon); ?>"></i> <?php echo e($transaction->category->name); ?>

                    </span>
                    <div>
                        <button onclick="editTransaction(<?php echo e($transaction->id); ?>, '<?php echo e($transaction->description); ?>', <?php echo e($transaction->amount); ?>, '<?php echo e($transaction->transaction_date->format('Y-m')); ?>', <?php echo e($transaction->category_id); ?>, <?php echo e($transaction->account_id ?? 'null'); ?>)" style="background: var(--orange); color: white; border: none; padding: 0.4rem 0.75rem; border-radius: 4px; margin-right: 0.5rem; cursor: pointer; font-size: 0.8rem;">Edit</button>
                        <button onclick="showDeleteModal(<?php echo e($transaction->id); ?>)" style="background: #dc3545; color: white; border: none; padding: 0.4rem 0.75rem; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">Delete</button>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding: 2rem; text-align: center; color: #6c757d;">No income data yet</div>
            <?php endif; ?>
        </div>
    </div>
    
    <style>
        @media (max-width: 768px) {
            .desktop-table { display: none; }
            .mobile-cards { display: block !important; }
        }
    </style>

    <!-- Modal Add/Edit -->
    <div id="addModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 12px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <h3 style="color: var(--blue-dark); margin-bottom: 1.5rem;">Add Income</h3>
            <form action="<?php echo e(route('transaksi.store')); ?>" method="POST" onsubmit="return showSaveModal(event, 'add')">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="type" value="income">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Date</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <select name="month" required style="flex: 1; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                            <option value="01" <?php echo e(date('m') == '01' ? 'selected' : ''); ?>>January</option>
                            <option value="02" <?php echo e(date('m') == '02' ? 'selected' : ''); ?>>February</option>
                            <option value="03" <?php echo e(date('m') == '03' ? 'selected' : ''); ?>>March</option>
                            <option value="04" <?php echo e(date('m') == '04' ? 'selected' : ''); ?>>April</option>
                            <option value="05" <?php echo e(date('m') == '05' ? 'selected' : ''); ?>>May</option>
                            <option value="06" <?php echo e(date('m') == '06' ? 'selected' : ''); ?>>June</option>
                            <option value="07" <?php echo e(date('m') == '07' ? 'selected' : ''); ?>>July</option>
                            <option value="08" <?php echo e(date('m') == '08' ? 'selected' : ''); ?>>August</option>
                            <option value="09" <?php echo e(date('m') == '09' ? 'selected' : ''); ?>>September</option>
                            <option value="10" <?php echo e(date('m') == '10' ? 'selected' : ''); ?>>October</option>
                            <option value="11" <?php echo e(date('m') == '11' ? 'selected' : ''); ?>>November</option>
                            <option value="12" <?php echo e(date('m') == '12' ? 'selected' : ''); ?>>December</option>
                        </select>
                        <input type="number" name="year" value="<?php echo e(date('Y')); ?>" min="1900" max="2100" required style="flex: 1; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
                    <input type="text" name="description" placeholder="Enter description" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Category</label>
                    <select name="category_id" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">Select Category</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Account (Optional)</label>
                    <select name="account_id" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">Select Account</option>
                        <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($account->id); ?>"><?php echo e($account->code); ?> - <?php echo e($account->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Amount</label>
                    <input type="number" name="amount" placeholder="0" min="0" step="0.01" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" onclick="closeModal('addModal')" style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer;">Cancel</button>
                    <button type="submit" style="background: #28a745; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer;">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 12px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <h3 style="color: var(--blue-dark); margin-bottom: 1.5rem;">Edit Income</h3>
            <form id="editForm" method="POST" onsubmit="return confirmSave('edit')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="type" value="income">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Date</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <select id="editMonth" name="month" required style="flex: 1; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                            <option value="01">January</option>
                            <option value="02">February</option>
                            <option value="03">March</option>
                            <option value="04">April</option>
                            <option value="05">May</option>
                            <option value="06">June</option>
                            <option value="07">July</option>
                            <option value="08">August</option>
                            <option value="09">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                        <input type="number" id="editYear" name="year" min="1900" max="2100" required style="flex: 1; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
                    <input type="text" id="editDescription" name="description" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Category</label>
                    <select id="editCategory" name="category_id" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Account (Optional)</label>
                    <select id="editAccount" name="account_id" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">Select Account</option>
                        <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($account->id); ?>"><?php echo e($account->code); ?> - <?php echo e($account->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Amount</label>
                    <input type="number" id="editAmount" name="amount" min="0" step="0.01" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" onclick="closeModal('editModal')" style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer;">Cancel</button>
                    <button type="submit" style="background: #28a745; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer;">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', filterTransactions);

        // Category filter functionality
        document.getElementById('categoryFilter').addEventListener('change', filterTransactions);
        
        // Month filter functionality
        document.getElementById('monthFilter').addEventListener('change', filterTransactions);
        
        // Year filter functionality
        document.getElementById('yearFilter').addEventListener('input', filterTransactions);
        
        function filterTransactions() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const selectedCategory = document.getElementById('categoryFilter').value.toLowerCase();
            const selectedMonth = document.getElementById('monthFilter').value;
            const selectedYear = document.getElementById('yearFilter').value;
            
            const rows = document.querySelectorAll('#incomeTable tr');
            const cards = document.querySelectorAll('.transaction-card');
            
            rows.forEach(row => {
                if (row.children.length > 1) {
                    const text = row.textContent.toLowerCase();
                    const categoryText = row.children[2].textContent.toLowerCase();
                    const accountText = row.children[3].textContent.toLowerCase();
                    const dateText = row.children[0].textContent; // Format: "Jan 2024"
                    
                    const matchesSearch = text.includes(searchTerm) || accountText.includes(searchTerm);
                    const matchesCategory = selectedCategory === '' || categoryText.includes(selectedCategory);
                    const matchesDate = checkDateMatch(dateText, selectedMonth, selectedYear);
                    
                    row.style.display = matchesSearch && matchesCategory && matchesDate ? '' : 'none';
                }
            });
            
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                const dateElement = card.querySelector('div:nth-child(1) > div:nth-child(2)');
                const dateText = dateElement ? dateElement.textContent : '';
                
                const matchesSearch = text.includes(searchTerm);
                const matchesCategory = selectedCategory === '' || text.includes(selectedCategory);
                const matchesDate = checkDateMatch(dateText, selectedMonth, selectedYear);
                
                card.style.display = matchesSearch && matchesCategory && matchesDate ? '' : 'none';
            });
        }
        
        function checkDateMatch(dateText, selectedMonth, selectedYear) {
            if (!selectedMonth && !selectedYear) return true;
            
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            
            let matchesMonth = true;
            let matchesYear = true;
            
            if (selectedMonth) {
                const monthIndex = parseInt(selectedMonth) - 1;
                const monthName = months[monthIndex];
                matchesMonth = dateText.includes(monthName);
            }
            
            if (selectedYear) {
                matchesYear = dateText.includes(selectedYear);
            }
            
            return matchesMonth && matchesYear;
        }

        // Confirmation functions
        function confirmSave(type) {
            const action = type === 'add' ? 'add this income' : 'save changes';
            return confirm('Are you sure you want to ' + action + '?');
        }
        
        function confirmDelete() {
            return confirm('Are you sure you want to delete this transaction? This action cannot be undone.');
        }
        
        // Edit transaction function
        function editTransaction(id, description, amount, date, categoryId, accountId = null) {
            document.getElementById('editForm').action = '/transaksi/' + id;
            document.getElementById('editDescription').value = description;
            document.getElementById('editAmount').value = amount;
            const [year, month] = date.split('-');
            document.getElementById('editMonth').value = month;
            document.getElementById('editYear').value = year;
            document.getElementById('editCategory').value = categoryId;
            document.getElementById('editAccount').value = accountId || '';
            openModal('editModal');
        }
        
        // Custom confirmation modals
        let pendingAction = null;
        
        function showSaveModal(event, type) {
            event.preventDefault();
            const action = type === 'add' ? 'add this income' : 'save changes';
            document.getElementById('confirmTitle').textContent = 'Confirm Action';
            document.getElementById('confirmMessage').textContent = 'Are you sure you want to ' + action + '?';
            document.getElementById('confirmModal').style.display = 'flex';
            pendingAction = () => event.target.submit();
            return false;
        }
        
        function showDeleteModal(id) {
            document.getElementById('confirmTitle').textContent = 'Delete Transaction';
            document.getElementById('confirmMessage').textContent = 'Are you sure you want to delete this transaction? This action cannot be undone.';
            document.getElementById('confirmModal').style.display = 'flex';
            pendingAction = () => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/transaksi/' + id;
                form.innerHTML = '<?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?>';
                document.body.appendChild(form);
                form.submit();
            };
        }
        
        function confirmAction() {
            if (pendingAction) {
                pendingAction();
                pendingAction = null;
            }
            closeConfirmModal();
        }
        
        function closeConfirmModal() {
            document.getElementById('confirmModal').style.display = 'none';
            pendingAction = null;
        }
    </script>
    
    <!-- Custom Confirmation Modal -->
    <div id="confirmModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 12px; width: 90%; max-width: 400px; text-align: center;">
            <h3 id="confirmTitle" style="color: var(--blue-dark); margin-bottom: 1rem;">Confirm Action</h3>
            <p id="confirmMessage" style="color: #6c757d; margin-bottom: 2rem;">Are you sure you want to proceed?</p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <button onclick="closeConfirmModal()" style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer;">Cancel</button>
                <button onclick="confirmAction()" style="background: #dc3545; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer;">Confirm</button>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/pemasukan.blade.php ENDPATH**/ ?>