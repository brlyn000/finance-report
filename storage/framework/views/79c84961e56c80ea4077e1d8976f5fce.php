<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Transactions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Transactions']); ?>
    <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 2rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); margin-bottom: 2rem; border: 1px solid rgba(255,255,255,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div>
                <h2 style="color: var(--blue-dark); font-weight: 700; margin-bottom: 0.5rem; font-size: 1.75rem;">Transaction Management</h2>
                <p style="color: #6c757d; font-size: 1rem; margin: 0;">Manage all your financial transactions</p>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <button onclick="openAddModal()" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 1rem 1.5rem; border-radius: 12px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 15px rgba(40,167,69,0.3); transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(40,167,69,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(40,167,69,0.3)'">
                    <i class="fas fa-plus"></i>Add Transaction
                </button>
                <?php if($transactions->count() > 0): ?>
                <button onclick="confirmDeleteAll()" style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border: none; padding: 1rem 1.5rem; border-radius: 12px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 15px rgba(220,53,69,0.3); transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(220,53,69,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(220,53,69,0.3)'">
                    <i class="fas fa-trash"></i>Delete All
                </button>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Filters -->
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: center;">
            <div style="display: flex; align-items: center; gap: 0.75rem; background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-calendar-alt" style="color: var(--blue-dark);"></i>
                <select id="monthFilter" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; font-weight: 500; background: #f8f9fa; transition: all 0.3s ease; min-width: 120px;" onfocus="this.style.borderColor='var(--blue-dark)'; this.style.background='white'" onblur="this.style.borderColor='#e9ecef'; this.style.background='#f8f9fa'">
                    <option value="">All Months</option>
                    <?php for($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo e($m); ?>" <?php echo e(request('month') == $m ? 'selected' : ''); ?>><?php echo e(date('F', mktime(0, 0, 0, $m, 1))); ?></option>
                    <?php endfor; ?>
                </select>
                <input type="number" id="yearFilter" value="<?php echo e(request('year', date('Y'))); ?>" min="2020" max="2030" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; width: 100px; font-weight: 500; background: #f8f9fa; transition: all 0.3s ease;" onfocus="this.style.borderColor='var(--blue-dark)'; this.style.background='white'" onblur="this.style.borderColor='#e9ecef'; this.style.background='#f8f9fa'">
            </div>
            <div style="display: flex; align-items: center; gap: 0.75rem; background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-filter" style="color: var(--blue-dark);"></i>
                <select id="typeFilter" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; font-weight: 500; background: #f8f9fa; transition: all 0.3s ease; min-width: 120px;" onfocus="this.style.borderColor='var(--blue-dark)'; this.style.background='white'" onblur="this.style.borderColor='#e9ecef'; this.style.background='#f8f9fa'">
                    <option value="">All Types</option>
                    <option value="income" <?php echo e(request('type') == 'income' ? 'selected' : ''); ?>>Income</option>
                    <option value="expense" <?php echo e(request('type') == 'expense' ? 'selected' : ''); ?>>Expense</option>
                </select>
            </div>
            <div style="display: flex; align-items: center; gap: 0.75rem; background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-search" style="color: var(--blue-dark);"></i>
                <input type="text" id="searchInput" placeholder="Search transactions..." value="<?php echo e(request('search')); ?>" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; font-weight: 500; background: #f8f9fa; transition: all 0.3s ease; min-width: 200px;" onfocus="this.style.borderColor='var(--blue-dark)'; this.style.background='white'" onblur="this.style.borderColor='#e9ecef'; this.style.background='#f8f9fa'">
            </div>
            <button onclick="applyFilters()" style="background: linear-gradient(135deg, var(--orange), #e6741a); color: white; border: none; padding: 1rem 1.5rem; border-radius: 12px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 15px rgba(255,130,28,0.3); transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(255,130,28,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(255,130,28,0.3)'">
                <i class="fas fa-search"></i>Filter
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(40,167,69,0.3); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 0.9rem; opacity: 0.9;">Total Income</h3>
                    <p style="margin: 0; font-size: 1.75rem; font-weight: bold;">$<?php echo e(number_format($totalIncome, 0, '.', ',')); ?></p>
                </div>
                <i class="fas fa-arrow-up" style="font-size: 2rem; opacity: 0.8;"></i>
            </div>
        </div>
        
        <div style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(220,53,69,0.3); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 0.9rem; opacity: 0.9;">Total Expenses</h3>
                    <p style="margin: 0; font-size: 1.75rem; font-weight: bold;">$<?php echo e(number_format($totalExpense, 0, '.', ',')); ?></p>
                </div>
                <i class="fas fa-arrow-down" style="font-size: 2rem; opacity: 0.8;"></i>
            </div>
        </div>
        
        <div style="background: linear-gradient(135deg, var(--blue-dark), #0056b3); color: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,62,127,0.3); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 0.9rem; opacity: 0.9;">Net Balance</h3>
                    <p style="margin: 0; font-size: 1.75rem; font-weight: bold;">$<?php echo e(number_format($totalIncome - $totalExpense, 0, '.', ',')); ?></p>
                </div>
                <i class="fas fa-wallet" style="font-size: 2rem; opacity: 0.8;"></i>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div style="background: white; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); overflow: hidden; border: 1px solid rgba(0,0,0,0.05);">
        <!-- Desktop Table -->
        <div class="desktop-table">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <tr>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Date</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Description</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Category</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Account</th>
                        <th style="padding: 1rem; text-align: right; font-weight: 600;">Debit</th>
                        <th style="padding: 1rem; text-align: right; font-weight: 600;">Credit</th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="border-bottom: 1px solid #f1f3f4; transition: background-color 0.2s ease;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 1rem;"><?php echo e($transaction->transaction_date->format('d M Y')); ?></td>
                        <td style="padding: 1rem; font-weight: 500;"><?php echo e($transaction->description); ?></td>
                        <td style="padding: 1rem;">
                            <span style="background: <?php echo e($transaction->category->color ?? '#6c757d'); ?>; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">
                                <?php echo e($transaction->category->name); ?>

                            </span>
                        </td>
                        <td style="padding: 1rem;"><?php echo e($transaction->account ? $transaction->account->code . ' - ' . $transaction->account->name : 'No Account'); ?></td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600; color: #28a745;">
                            <?php echo e($transaction->debit > 0 ? '$' . number_format($transaction->debit, 0, '.', ',') : ''); ?>

                        </td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600; color: #dc3545;">
                            <?php echo e($transaction->credit > 0 ? '$' . number_format($transaction->credit, 0, '.', ',') : ''); ?>

                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <button onclick="editTransaction(<?php echo e($transaction->id); ?>)" style="background: var(--orange); color: white; border: none; padding: 0.5rem; border-radius: 8px; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteTransaction(<?php echo e($transaction->id); ?>)" style="background: #dc3545; color: white; border: none; padding: 0.5rem; border-radius: 8px; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="padding: 3rem; text-align: center; color: #6c757d;">
                            <i class="fas fa-receipt" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <h3 style="margin: 0 0 0.5rem 0;">No transactions found</h3>
                            <p style="margin: 0;">Start by adding your first transaction</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="mobile-cards" style="display: none;">
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="padding: 1.5rem; border-bottom: 1px solid #f1f3f4; background: white;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 0.5rem 0; color: var(--blue-dark); font-weight: 600;"><?php echo e($transaction->description); ?></h4>
                        <p style="margin: 0; color: #6c757d; font-size: 0.9rem;"><?php echo e($transaction->transaction_date->format('d M Y')); ?></p>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 1.25rem; font-weight: bold; color: <?php echo e($transaction->type === 'income' ? '#28a745' : '#dc3545'); ?>; margin-bottom: 0.25rem;">
                            $<?php echo e(number_format($transaction->amount, 0, '.', ',')); ?>

                        </div>
                        <span style="background: <?php echo e($transaction->type === 'income' ? '#28a745' : '#dc3545'); ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.7rem; text-transform: uppercase;">
                            <?php echo e($transaction->type); ?>

                        </span>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="background: <?php echo e($transaction->category->color ?? '#6c757d'); ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.7rem; margin-right: 0.5rem;">
                            <?php echo e($transaction->category->name); ?>

                        </span>
                        <span style="color: #6c757d; font-size: 0.8rem;"><?php echo e($transaction->account ? $transaction->account->code : 'N/A'); ?></span>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button onclick="editTransaction(<?php echo e($transaction->id); ?>)" style="background: var(--orange); color: white; border: none; padding: 0.5rem; border-radius: 8px; cursor: pointer;">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteTransaction(<?php echo e($transaction->id); ?>)" style="background: #dc3545; color: white; border: none; padding: 0.5rem; border-radius: 8px; cursor: pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding: 3rem; text-align: center; color: #6c757d;">
                <i class="fas fa-receipt" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                <h3 style="margin: 0 0 0.5rem 0;">No transactions found</h3>
                <p style="margin: 0;">Start by adding your first transaction</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pagination -->
    <?php if($transactions->hasPages()): ?>
    <div style="margin-top: 2rem; display: flex; justify-content: center;">
        <?php echo e($transactions->links()); ?>

    </div>
    <?php endif; ?>

    <!-- Add/Edit Modal -->
    <div id="transactionModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.5); z-index: 99999; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 16px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <h3 id="modalTitle" style="margin: 0 0 1.5rem 0; color: var(--blue-dark);">Add Transaction</h3>
            <form id="transactionForm">
                <input type="hidden" id="transactionId">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Date</label>
                    <input type="date" id="transaction_date" required style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Category</label>
                    <select id="category_id" required style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                        <option value="">Select Category</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                
                <!-- Debit Section -->
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #28a745;">
                    <h4 style="margin: 0 0 1rem 0; color: #28a745; font-weight: 600;">Debit Entry</h4>
                    <div style="margin-bottom: 0.75rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Description</label>
                        <input type="text" id="debit_description" style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 0.75rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Account</label>
                        <select id="debit_account_id" style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                            <option value="">Select Account</option>
                            <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($account->id); ?>"><?php echo e($account->code); ?> - <?php echo e($account->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Amount</label>
                        <input type="number" id="debit_amount" min="0" step="0.01" style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                    </div>
                </div>
                
                <!-- Credit Section -->
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #dc3545;">
                    <h4 style="margin: 0 0 1rem 0; color: #dc3545; font-weight: 600;">Credit Entry</h4>
                    <div style="margin-bottom: 0.75rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Description</label>
                        <input type="text" id="credit_description" style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 0.75rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Account</label>
                        <select id="credit_account_id" style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                            <option value="">Select Account</option>
                            <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($account->id); ?>"><?php echo e($account->code); ?> - <?php echo e($account->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Amount</label>
                        <input type="number" id="credit_amount" min="0" step="0.01" style="width: 100%; padding: 0.75rem; border: 2px solid #e9ecef; border-radius: 8px;">
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" onclick="closeModal()" style="background: #6c757d; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer;">Cancel</button>
                    <button type="submit" style="background: var(--blue-dark); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer;">Save</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            .desktop-table { display: none !important; }
            .mobile-cards { display: block !important; }
        }
    </style>

    <script>
        function applyFilters() {
            const month = document.getElementById('monthFilter').value;
            const year = document.getElementById('yearFilter').value;
            const type = document.getElementById('typeFilter').value;
            const search = document.getElementById('searchInput').value;
            
            const params = new URLSearchParams();
            if (month) params.append('month', month);
            if (year) params.append('year', year);
            if (type) params.append('type', type);
            if (search) params.append('search', search);
            
            window.location.href = `<?php echo e(route('laporan.transactions')); ?>?${params.toString()}`;
        }
        
        // Search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });

        function openAddModal() {
            console.log('Opening add modal...');
            document.getElementById('modalTitle').textContent = 'Add Transaction';
            document.getElementById('transactionForm').reset();
            document.getElementById('transactionId').value = '';
            document.getElementById('debit_description').value = '';
            document.getElementById('debit_amount').value = '';
            document.getElementById('debit_account_id').value = '';
            document.getElementById('credit_description').value = '';
            document.getElementById('credit_amount').value = '';
            document.getElementById('credit_account_id').value = '';
            document.getElementById('transaction_date').value = new Date().toISOString().split('T')[0];
            const modal = document.getElementById('transactionModal');
            console.log('Modal element:', modal);
            modal.style.display = 'flex';
            console.log('Modal display set to flex');
        }

        function editTransaction(id) {
            console.log('Editing transaction:', id);
            // Fetch transaction data and populate modal
            fetch(`/transactions/${id}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Transaction data:', data);
                    document.getElementById('modalTitle').textContent = 'Edit Transaction';
                    document.getElementById('transactionId').value = data.id;
                    
                    // Clear all fields first
                    document.getElementById('debit_description').value = '';
                    document.getElementById('debit_amount').value = '';
                    document.getElementById('debit_account_id').value = '';
                    document.getElementById('credit_description').value = '';
                    document.getElementById('credit_amount').value = '';
                    document.getElementById('credit_account_id').value = '';
                    
                    // Populate fields based on debit/credit
                    if (data.debit > 0) {
                        document.getElementById('debit_description').value = data.description;
                        document.getElementById('debit_amount').value = data.debit;
                        document.getElementById('debit_account_id').value = data.account_id;
                    }
                    if (data.credit > 0) {
                        document.getElementById('credit_description').value = data.description;
                        document.getElementById('credit_amount').value = data.credit;
                        document.getElementById('credit_account_id').value = data.account_id;
                    }
                    
                    document.getElementById('category_id').value = data.category_id;
                    document.getElementById('transaction_date').value = data.transaction_date;
                    document.getElementById('transactionModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Error fetching transaction:', error);
                    alert('Error loading transaction data. Please try again.');
                });
        }

        function deleteTransaction(id) {
            if (confirm('Are you sure you want to delete this transaction?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/transactions/${id}`;
                form.innerHTML = `
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function confirmDeleteAll() {
            if (confirm('Are you sure you want to delete ALL transactions? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?php echo e(route('transactions.destroyAll')); ?>';
                form.innerHTML = `<?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>`;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function closeModal() {
            document.getElementById('transactionModal').style.display = 'none';
        }

        document.getElementById('transactionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const id = document.getElementById('transactionId').value;
            const method = id ? 'PUT' : 'POST';
            const url = id ? `/transactions/${id}` : '/transactions';
            
            const debitAmount = parseFloat(document.getElementById('debit_amount').value) || 0;
            const creditAmount = parseFloat(document.getElementById('credit_amount').value) || 0;
            
            if (debitAmount === 0 && creditAmount === 0) {
                alert('Please enter at least one debit or credit amount');
                return;
            }
            
            // Allow either debit only, credit only, or balanced entry
            if (debitAmount > 0 && creditAmount > 0 && debitAmount !== creditAmount) {
                alert('If both debit and credit are entered, amounts must be equal');
                return;
            }
            
            // Handle edit vs create
            if (id) {
                // Edit existing transaction
                const formData = new FormData();
                formData.append('description', debitAmount > 0 ? document.getElementById('debit_description').value : document.getElementById('credit_description').value);
                formData.append('debit', debitAmount);
                formData.append('credit', creditAmount);
                formData.append('amount', debitAmount > 0 ? debitAmount : creditAmount);
                formData.append('type', debitAmount > 0 ? 'expense' : 'income');
                formData.append('category_id', document.getElementById('category_id').value);
                formData.append('account_id', debitAmount > 0 ? document.getElementById('debit_account_id').value : document.getElementById('credit_account_id').value);
                formData.append('transaction_date', document.getElementById('transaction_date').value);
                formData.append('_token', '<?php echo e(csrf_token()); ?>');
                formData.append('_method', 'PUT');
                
                fetch(`/transactions/${id}`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error updating transaction');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating transaction');
                });
            } else {
                // Create new transaction
                if (debitAmount > 0) {
                    const debitData = new FormData();
                    debitData.append('description', document.getElementById('debit_description').value);
                    debitData.append('debit', debitAmount);
                    debitData.append('credit', 0);
                    debitData.append('amount', debitAmount);
                    debitData.append('type', 'expense');
                    debitData.append('category_id', document.getElementById('category_id').value);
                    debitData.append('account_id', document.getElementById('debit_account_id').value);
                    debitData.append('transaction_date', document.getElementById('transaction_date').value);
                    debitData.append('_token', '<?php echo e(csrf_token()); ?>');
                    
                    fetch('/transactions', {
                        method: 'POST',
                        body: debitData
                    }).then(() => {
                        if (creditAmount > 0) {
                            const creditData = new FormData();
                            creditData.append('description', document.getElementById('credit_description').value);
                            creditData.append('debit', 0);
                            creditData.append('credit', creditAmount);
                            creditData.append('amount', creditAmount);
                            creditData.append('type', 'income');
                            creditData.append('category_id', document.getElementById('category_id').value);
                            creditData.append('account_id', document.getElementById('credit_account_id').value);
                            creditData.append('transaction_date', document.getElementById('transaction_date').value);
                            creditData.append('_token', '<?php echo e(csrf_token()); ?>');
                            
                            fetch('/transactions', {
                                method: 'POST',
                                body: creditData
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            location.reload();
                        }
                    });
                } else if (creditAmount > 0) {
                    const creditData = new FormData();
                    creditData.append('description', document.getElementById('credit_description').value);
                    creditData.append('debit', 0);
                    creditData.append('credit', creditAmount);
                    creditData.append('amount', creditAmount);
                    creditData.append('type', 'income');
                    creditData.append('category_id', document.getElementById('category_id').value);
                    creditData.append('account_id', document.getElementById('credit_account_id').value);
                    creditData.append('transaction_date', document.getElementById('transaction_date').value);
                    creditData.append('_token', '<?php echo e(csrf_token()); ?>');
                    
                    fetch('/transactions', {
                        method: 'POST',
                        body: creditData
                    }).then(() => {
                        location.reload();
                    });
                }
            }
        });

        // Close modal when clicking outside
        document.getElementById('transactionModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/laporan/transactions.blade.php ENDPATH**/ ?>