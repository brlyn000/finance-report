<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Chart of Accounts']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Chart of Accounts']); ?>
<div style="padding: 2rem; background: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Breadcrumbs -->
        <div style="margin-bottom: 1rem;">
            <nav style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #6c757d;">
                <a href="<?php echo e(route('dashboard')); ?>" style="color: var(--blue-dark); text-decoration: none; display: flex; align-items: center; gap: 0.25rem;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                <span>Chart of Accounts</span>
            </nav>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="<?php echo e(route('dashboard')); ?>" style="background: white; color: var(--blue-dark); border: 1px solid #e9ecef; padding: 0.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; display: flex; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 style="color: var(--blue-dark); font-size: 2rem; font-weight: bold; margin: 0;">Chart of Accounts</h1>
            </div>
            <button onclick="showAddModal()" style="background: var(--orange); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 500;">Add Account</button>
        </div>

        <?php if(session('success')): ?>
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #f5c6cb;">
            <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>

        <?php $__currentLoopData = ['asset' => 'ASET', 'liability' => 'LIABILITAS', 'equity' => 'EKUITAS', 'revenue' => 'PENDAPATAN', 'expense' => 'BEBAN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $title): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(isset($accounts[$type])): ?>
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem; overflow: hidden;">
            <div style="background: var(--blue-dark); color: white; padding: 1rem; font-weight: bold; font-size: 1.1rem;">
                <?php echo e($title); ?>

            </div>
            <!-- Desktop Table -->
            <div class="desktop-table" style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #f8f9fa;">
                        <tr>
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">Code</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">Account Name</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">Subtype</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600;">Status</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $accounts[$type]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="border-bottom: 1px solid #f1f3f4;">
                            <td style="padding: 1rem; font-weight: 600; color: var(--blue-dark);"><?php echo e($account->code); ?></td>
                            <td style="padding: 1rem;"><?php echo e($account->name); ?></td>
                            <td style="padding: 1rem;">
                                <span style="background: #e9ecef; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                    <?php echo e(ucwords(str_replace('_', ' ', $account->subtype))); ?>

                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <span style="background: <?php echo e($account->is_active ? '#28a745' : '#dc3545'); ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                    <?php echo e($account->is_active ? 'Active' : 'Inactive'); ?>

                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <button onclick="editAccount(<?php echo e($account->id); ?>, '<?php echo e($account->code); ?>', '<?php echo e($account->name); ?>', '<?php echo e($account->type); ?>', '<?php echo e($account->subtype); ?>', '<?php echo e($account->description); ?>', <?php echo e($account->is_active ? 'true' : 'false'); ?>)" style="background: var(--orange); color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; margin-right: 0.25rem; cursor: pointer;">Edit</button>
                                <button onclick="deleteAccount(<?php echo e($account->id); ?>)" style="background: #dc3545; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer;">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="mobile-cards" style="display: none;">
                <?php $__currentLoopData = $accounts[$type]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="padding: 1.5rem; border-bottom: 1px solid #f1f3f4; background: white;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                        <div style="flex: 1;">
                            <h4 style="margin: 0 0 0.5rem 0; color: var(--blue-dark); font-weight: 600;"><?php echo e($account->name); ?></h4>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <span style="background: var(--blue-dark); color: white; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600;"><?php echo e($account->code); ?></span>
                                <span style="background: #e9ecef; color: #6c757d; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.8rem;">
                                    <?php echo e(ucwords(str_replace('_', ' ', $account->subtype))); ?>

                                </span>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <span style="background: <?php echo e($account->is_active ? '#28a745' : '#dc3545'); ?>; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">
                                <?php echo e($account->is_active ? '✓ Active' : '✗ Inactive'); ?>

                            </span>
                        </div>
                    </div>
                    <?php if($account->description): ?>
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                        <div style="font-weight: 500; color: var(--blue-dark); margin-bottom: 0.5rem; font-size: 0.9rem;">Description</div>
                        <div style="color: #6c757d; font-size: 0.9rem;"><?php echo e($account->description); ?></div>
                    </div>
                    <?php endif; ?>
                    <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                        <button onclick="editAccount(<?php echo e($account->id); ?>, '<?php echo e($account->code); ?>', '<?php echo e($account->name); ?>', '<?php echo e($account->type); ?>', '<?php echo e($account->subtype); ?>', '<?php echo e($account->description); ?>', <?php echo e($account->is_active ? 'true' : 'false'); ?>)" 
                                style="background: var(--orange); color: white; border: none; padding: 0.75rem 1rem; border-radius: 8px; cursor: pointer; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="deleteAccount(<?php echo e($account->id); ?>)" 
                                style="background: #dc3545; color: white; border: none; padding: 0.75rem 1rem; border-radius: 8px; cursor: pointer; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="accountModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; padding: 1rem; box-sizing: border-box;">
    <div style="background: white; padding: 2rem; border-radius: 12px; width: 100%; max-width: 500px; max-height: calc(100vh - 2rem); overflow-y: auto;">
        <h3 id="modalTitle" style="color: var(--blue-dark); margin-bottom: 1.5rem;">Add Account</h3>
        <form id="accountForm" method="POST">
            <?php echo csrf_field(); ?>
            <div id="methodField"></div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Account Code</label>
                <input type="text" name="code" id="code" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Account Name</label>
                <input type="text" name="name" id="name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Type</label>
                <select name="type" id="type" required onchange="updateSubtypes()" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="">Select Type</option>
                    <option value="asset">Asset</option>
                    <option value="liability">Liability</option>
                    <option value="equity">Equity</option>
                    <option value="revenue">Revenue</option>
                    <option value="expense">Expense</option>
                </select>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Subtype</label>
                <select name="subtype" id="subtype" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="">Select Subtype</option>
                </select>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
                <textarea name="description" id="description" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; height: 80px;"></textarea>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked style="margin-right: 0.5rem;">
                    <span>Active</span>
                </label>
            </div>
            
            <div style="display: flex; gap: 1rem; padding-bottom: 2rem;">
                <button type="submit" style="flex: 1; background: var(--orange); color: white; border: none; padding: 0.75rem; border-radius: 8px; cursor: pointer; font-weight: 500;">Save</button>
                <button type="button" onclick="closeModal()" style="flex: 1; background: #6c757d; color: white; border: none; padding: 0.75rem; border-radius: 8px; cursor: pointer; font-weight: 500;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
const subtypes = {
    asset: [
        {value: 'current_asset', text: 'Current Asset'},
        {value: 'non_current_asset', text: 'Non-Current Asset'}
    ],
    liability: [
        {value: 'current_liability', text: 'Current Liability'},
        {value: 'long_term_liability', text: 'Long-term Liability'}
    ],
    equity: [
        {value: 'equity', text: 'Equity'}
    ],
    revenue: [
        {value: 'revenue', text: 'Revenue'}
    ],
    expense: [
        {value: 'cost_of_service', text: 'Cost of Service'},
        {value: 'operating_expense', text: 'Operating Expense'},
        {value: 'other_expense', text: 'Other Expense'}
    ]
};

function showAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Account';
    document.getElementById('accountForm').action = '<?php echo e(route("accounts.store")); ?>';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('accountForm').reset();
    document.getElementById('is_active').checked = true;
    document.getElementById('accountModal').style.display = 'flex';
}

function editAccount(id, code, name, type, subtype, description, isActive) {
    document.getElementById('modalTitle').textContent = 'Edit Account';
    document.getElementById('accountForm').action = `/accounts/${id}`;
    document.getElementById('methodField').innerHTML = '<?php echo method_field("PUT"); ?>';
    
    document.getElementById('code').value = code;
    document.getElementById('name').value = name;
    document.getElementById('type').value = type;
    document.getElementById('description').value = description;
    document.getElementById('is_active').checked = isActive;
    
    updateSubtypes();
    document.getElementById('subtype').value = subtype;
    
    document.getElementById('accountModal').style.display = 'flex';
}

function updateSubtypes() {
    const type = document.getElementById('type').value;
    const subtypeSelect = document.getElementById('subtype');
    
    subtypeSelect.innerHTML = '<option value="">Select Subtype</option>';
    
    if (type && subtypes[type]) {
        subtypes[type].forEach(subtype => {
            const option = document.createElement('option');
            option.value = subtype.value;
            option.textContent = subtype.text;
            subtypeSelect.appendChild(option);
        });
    }
}

function closeModal() {
    document.getElementById('accountModal').style.display = 'none';
}

function deleteAccount(id) {
    if (confirm('Are you sure you want to delete this account?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/accounts/${id}`;
        form.innerHTML = '<?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?>';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<style>
@media (max-width: 768px) {
    .desktop-table { display: none !important; }
    .mobile-cards { display: block !important; }
}
</style>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/accounts/index.blade.php ENDPATH**/ ?>