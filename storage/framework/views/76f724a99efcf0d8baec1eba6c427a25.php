<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Kategori']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Kategori']); ?>
    <!-- Breadcrumbs -->
    <div style="margin-bottom: 1rem;">
        <nav style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #6c757d;">
            <a href="<?php echo e(route('dashboard')); ?>" style="color: var(--blue-dark); text-decoration: none; display: flex; align-items: center; gap: 0.25rem;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <span>Categories</span>
        </nav>
    </div>
    
    <?php if(session('success')): ?>
    <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
        <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <a href="<?php echo e(route('dashboard')); ?>" style="background: white; color: var(--blue-dark); border: 1px solid #e9ecef; padding: 0.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; display: flex; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 style="color: var(--blue-dark); font-weight: 600; margin: 0;">Manage Categories</h2>
            </div>
            <p style="color: #6c757d; margin: 0;">Set up categories to group your transactions</p>
        </div>
        <button style="background: var(--orange); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;" onclick="openModal('addModal')">
            <i class="fas fa-plus"></i> Add Category
        </button>
    </div>

    <!-- Quick Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid #28a745;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="background: #28a745; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div>
                    <h3 style="color: #6c757d; font-size: 0.9rem; margin: 0;">Income</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: #28a745; margin: 0;"><?php echo e($categories->where('type', 'income')->count()); ?></p>
                </div>
            </div>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid #dc3545;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="background: #dc3545; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <h3 style="color: #6c757d; font-size: 0.9rem; margin: 0;">Expenses</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: #dc3545; margin: 0;"><?php echo e($categories->where('type', 'expense')->count()); ?></p>
                </div>
            </div>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid var(--orange);">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="background: var(--orange); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tags"></i>
                </div>
                <div>
                    <h3 style="color: #6c757d; font-size: 0.9rem; margin: 0;">Total</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: var(--orange); margin: 0;"><?php echo e($categories->count()); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 250px;">
                <input type="text" placeholder="🔍 Search categories..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;" id="searchInput">
            </div>
            <div>
                <select id="typeFilter" style="padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; min-width: 150px; font-size: 0.9rem;">
                    <option value="">📋 All Types</option>
                    <option value="income">💰 Income</option>
                    <option value="expense">💸 Expenses</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="background: #f8f9fa; padding: 1rem; border-bottom: 1px solid #dee2e6;">
            <h3 style="margin: 0; color: var(--blue-dark); font-weight: 600;">
                <i class="fas fa-list" style="margin-right: 0.5rem;"></i>
                Category List
            </h3>
        </div>
        
        <!-- Desktop Table -->
        <div class="desktop-table" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--blue-dark); border-bottom: 1px solid #dee2e6;">
                            <i class="fas fa-tag" style="margin-right: 0.5rem;"></i>Category
                        </th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--blue-dark); border-bottom: 1px solid #dee2e6;">
                            <i class="fas fa-exchange-alt" style="margin-right: 0.5rem;"></i>Type
                        </th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--blue-dark); border-bottom: 1px solid #dee2e6;">
                            <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>Description
                        </th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--blue-dark); border-bottom: 1px solid #dee2e6;">
                            <i class="fas fa-chart-bar" style="margin-right: 0.5rem;"></i>Transactions
                        </th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--blue-dark); border-bottom: 1px solid #dee2e6;">
                            <i class="fas fa-cogs" style="margin-right: 0.5rem;"></i>Actions
                        </th>
                    </tr>
                </thead>
                <tbody id="categoryTable">
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="category-row" data-type="<?php echo e($category->type); ?>" style="border-bottom: 1px solid #f1f3f4; transition: background-color 0.2s;">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="background: <?php echo e($category->type === 'income' ? '#28a745' : '#dc3545'); ?>; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="<?php echo e($category->icon); ?>" style="font-size: 1rem;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: var(--blue-dark);"><?php echo e($category->name); ?></div>
                                    <div style="font-size: 0.8rem; color: #6c757d;"><?php echo e($category->icon); ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <span style="background: <?php echo e($category->type === 'income' ? '#28a745' : '#dc3545'); ?>; color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">
                                <?php echo e($category->type === 'income' ? '💰 Income' : '💸 Expenses'); ?>

                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="color: #6c757d; font-size: 0.9rem;">
                                <?php echo e($category->description ?: 'No description'); ?>

                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="background: #f8f9fa; padding: 0.4rem 0.8rem; border-radius: 20px; display: inline-block;">
                                <span style="font-weight: 600; color: var(--blue-dark);"><?php echo e($category->transactions_count ?? 0); ?></span>
                                <span style="font-size: 0.8rem; color: #6c757d;">transactions</span>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <button onclick="editCategory(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>', '<?php echo e($category->type); ?>', '<?php echo e($category->icon); ?>', '<?php echo e($category->description); ?>')" 
                                        style="background: var(--orange); color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.8rem; display: flex; align-items: center; gap: 0.25rem;"
                                        title="Edit kategori">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button onclick="showDeleteModal(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>')" 
                                        style="background: #dc3545; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.8rem; display: flex; align-items: center; gap: 0.25rem;"
                                        title="Delete category">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="padding: 3rem; text-align: center; color: #6c757d;">
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                                <i class="fas fa-folder-open" style="font-size: 3rem; opacity: 0.3;"></i>
                                <div>
                                    <h4 style="margin: 0; color: #6c757d;">No categories yet</h4>
                                    <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">Add your first category to start grouping transactions</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="mobile-cards" style="display: none;">
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="category-row" data-type="<?php echo e($category->type); ?>" style="padding: 1.5rem; border-bottom: 1px solid #f1f3f4; background: white;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; flex: 1;">
                        <div style="background: <?php echo e($category->type === 'income' ? '#28a745' : '#dc3545'); ?>; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="<?php echo e($category->icon); ?>" style="font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 0.5rem 0; color: var(--blue-dark); font-weight: 600;"><?php echo e($category->name); ?></h4>
                            <span style="background: <?php echo e($category->type === 'income' ? '#28a745' : '#dc3545'); ?>; color: white; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.7rem; font-weight: 500;">
                                <?php echo e($category->type === 'income' ? '💰 Income' : '💸 Expenses'); ?>

                            </span>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="background: #f8f9fa; padding: 0.5rem 1rem; border-radius: 20px; margin-bottom: 0.5rem;">
                            <span style="font-weight: 600; color: var(--blue-dark); font-size: 1.1rem;"><?php echo e($category->transactions_count ?? 0); ?></span>
                            <div style="font-size: 0.7rem; color: #6c757d;">transactions</div>
                        </div>
                    </div>
                </div>
                <?php if($category->description): ?>
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <div style="font-weight: 500; color: var(--blue-dark); margin-bottom: 0.5rem; font-size: 0.9rem;">Description</div>
                    <div style="color: #6c757d; font-size: 0.9rem;"><?php echo e($category->description); ?></div>
                </div>
                <?php endif; ?>
                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <button onclick="editCategory(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>', '<?php echo e($category->type); ?>', '<?php echo e($category->icon); ?>', '<?php echo e($category->description); ?>')" 
                            style="background: var(--orange); color: white; border: none; padding: 0.75rem 1rem; border-radius: 8px; cursor: pointer; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button onclick="showDeleteModal(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>')" 
                            style="background: #dc3545; color: white; border: none; padding: 0.75rem 1rem; border-radius: 8px; cursor: pointer; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding: 3rem; text-align: center; color: #6c757d;">
                <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                    <i class="fas fa-folder-open" style="font-size: 3rem; opacity: 0.3;"></i>
                    <div>
                        <h4 style="margin: 0; color: #6c757d;">No categories yet</h4>
                        <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">Add your first category to start grouping transactions</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Add -->
    <div id="addModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; padding: 1rem; box-sizing: border-box;">
        <div style="background: white; padding: 2rem; border-radius: 12px; width: 100%; max-width: 500px; max-height: calc(100vh - 2rem); overflow-y: auto; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="background: var(--orange); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus"></i>
                </div>
                <div>
                    <h3 style="margin: 0; color: var(--blue-dark);">Add New Category</h3>
                    <p style="margin: 0; color: #6c757d; font-size: 0.9rem;">Create category to group transactions</p>
                </div>
            </div>
            
            <form action="<?php echo e(route('kategori.store')); ?>" method="POST" onsubmit="return showSaveModal(event, 'add')">
                <?php echo csrf_field(); ?>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-tag" style="margin-right: 0.5rem;"></i>Nama Kategori
                    </label>
                    <input type="text" name="name" placeholder="Example: Food, Salary, Transportation" required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-exchange-alt" style="margin-right: 0.5rem;"></i>Tipe Kategori
                    </label>
                    <select name="type" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
                        <option value="">Select category type</option>
                        <option value="income">💰 Income (money in)</option>
                        <option value="expense">💸 Expenses (money out)</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-icons" style="margin-right: 0.5rem;"></i>Icon FontAwesome
                    </label>
                    <input type="text" name="icon" placeholder="fas fa-utensils, fas fa-car, fas fa-home" required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
                    <small style="color: #6c757d; font-size: 0.8rem;">
                        Use FontAwesome class. Example: fas fa-utensils for food
                    </small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>Deskripsi (Opsional)
                    </label>
                    <textarea name="description" placeholder="Brief description about this category..." 
                              style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; height: 80px; resize: vertical; font-size: 0.9rem;"></textarea>
                </div>
                
                <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-bottom: 2rem;">
                    <button type="button" onclick="closeModal('addModal')" 
                            style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.9rem;">
                        <i class="fas fa-times" style="margin-right: 0.5rem;"></i>Cancel
                    </button>
                    <button type="submit" 
                            style="background: var(--orange); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.9rem;">
                        <i class="fas fa-save" style="margin-right: 0.5rem;"></i>Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; padding: 1rem; box-sizing: border-box;">
        <div style="background: white; padding: 2rem; border-radius: 12px; width: 100%; max-width: 500px; max-height: calc(100vh - 2rem); overflow-y: auto; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="background: var(--orange); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h3 style="margin: 0; color: var(--blue-dark);">Edit Category</h3>
                    <p style="margin: 0; color: #6c757d; font-size: 0.9rem;">Update category information</p>
                </div>
            </div>
            
            <form id="editForm" method="POST" onsubmit="return showSaveModal(event, 'edit')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-tag" style="margin-right: 0.5rem;"></i>Nama Kategori
                    </label>
                    <input type="text" id="editName" name="name" required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-exchange-alt" style="margin-right: 0.5rem;"></i>Tipe Kategori
                    </label>
                    <select id="editType" name="type" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
                        <option value="income">💰 Income</option>
                        <option value="expense">💸 Expenses</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-icons" style="margin-right: 0.5rem;"></i>Icon FontAwesome
                    </label>
                    <input type="text" id="editIcon" name="icon" required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>Deskripsi
                    </label>
                    <textarea id="editDescription" name="description" 
                              style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; height: 80px; resize: vertical; font-size: 0.9rem;"></textarea>
                </div>
                
                <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-bottom: 2rem;">
                    <button type="button" onclick="closeModal('editModal')" 
                            style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.9rem;">
                        <i class="fas fa-times" style="margin-right: 0.5rem;"></i>Cancel
                    </button>
                    <button type="submit" 
                            style="background: var(--orange); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-size: 0.9rem;">
                        <i class="fas fa-save" style="margin-right: 0.5rem;"></i>Update Category
                    </button>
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

        function editCategory(id, name, type, icon, description) {
            document.getElementById('editForm').action = '/kategori/' + id;
            document.getElementById('editName').value = name;
            document.getElementById('editType').value = type;
            document.getElementById('editIcon').value = icon;
            document.getElementById('editDescription').value = description || '';
            openModal('editModal');
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.category-row');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Type filter functionality
        document.getElementById('typeFilter').addEventListener('change', function() {
            const selectedType = this.value;
            const rows = document.querySelectorAll('.category-row');
            
            rows.forEach(row => {
                const rowType = row.getAttribute('data-type');
                row.style.display = selectedType === '' || rowType === selectedType ? '' : 'none';
            });
        });
        
        // Responsive CSS
        if (!document.getElementById('kategori-responsive-style')) {
            const responsiveStyle = document.createElement('style');
            responsiveStyle.id = 'kategori-responsive-style';
            responsiveStyle.textContent = `
                @media (max-width: 768px) {
                    .desktop-table { display: none !important; }
                    .mobile-cards { display: block !important; }
                }
            `;
            document.head.appendChild(responsiveStyle);
        }

        // Row hover effect
        document.querySelectorAll('.category-row').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
            });
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
        
        // Custom confirmation modals
        let pendingAction = null;
        
        function showSaveModal(event, type) {
            event.preventDefault();
            const action = type === 'add' ? 'add this category' : 'save changes';
            document.getElementById('confirmTitle').textContent = 'Confirm Action';
            document.getElementById('confirmMessage').textContent = 'Are you sure you want to ' + action + '?';
            document.getElementById('confirmModal').style.display = 'flex';
            pendingAction = () => event.target.submit();
            return false;
        }
        
        function showDeleteModal(id, name) {
            document.getElementById('confirmTitle').textContent = 'Delete Category';
            document.getElementById('confirmMessage').textContent = 'Are you sure you want to delete category "' + name + '"? All transactions with this category will lose their category assignment.';
            document.getElementById('confirmModal').style.display = 'flex';
            pendingAction = () => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/kategori/' + id;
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
    <div id="confirmModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; padding: 1rem; box-sizing: border-box;">
        <div style="background: white; padding: 2rem; border-radius: 12px; width: 100%; max-width: 400px; text-align: center;">
            <h3 id="confirmTitle" style="color: var(--blue-dark); margin-bottom: 1rem;">Confirm Action</h3>
            <p id="confirmMessage" style="color: #6c757d; margin-bottom: 2rem;">Are you sure you want to proceed?</p>
            <div style="display: flex; gap: 1rem; justify-content: center; padding-bottom: 1rem;">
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
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/kategori.blade.php ENDPATH**/ ?>