<x-layouts.app title="General Ledger">
    <!-- Breadcrumbs -->
    <div style="margin-bottom: 1rem;">
        <nav style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #6c757d;">
            <a href="{{ route('dashboard') }}" style="color: var(--blue-dark); text-decoration: none; display: flex; align-items: center; gap: 0.25rem;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <a href="{{ route('laporan') }}" style="color: var(--blue-dark); text-decoration: none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">Reports</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <span>General Ledger</span>
        </nav>
    </div>
    
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
            <a href="{{ route('laporan') }}" style="background: white; color: var(--blue-dark); border: 1px solid #e9ecef; padding: 0.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; display: flex; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 style="color: var(--blue-dark); font-weight: 700; margin: 0; font-size: 1.75rem;">General Ledger</h2>
        </div>
        <p style="color: #6c757d; font-size: 1rem; margin: 0;">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
    </div>
    
    <div style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
        <div style="background: white; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #e9ecef; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-building" style="color: var(--blue-dark);"></i>
            <select id="accountSelect" style="border: none; background: none; outline: none; min-width: 200px;">
                <option value="all" {{ request()->get('view_all') ? 'selected' : '' }}>📊 View All Accounts</option>
                @foreach($accounts as $acc)
                <option value="{{ $acc->id }}" {{ $acc->id == $accountId ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div style="background: white; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #e9ecef; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-calendar" style="color: var(--blue-dark);"></i>
            <select id="monthSelect" style="border: none; background: none; outline: none;">
                @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                @endfor
            </select>
            <input type="number" id="yearSelect" value="{{ $year }}" min="2020" max="2030" style="border: none; background: none; outline: none; width: 80px;">
        </div>
        
        <div style="background: white; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #e9ecef; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-search" style="color: var(--blue-dark);"></i>
            <input type="text" id="searchInput" placeholder="Search ledger entries..." value="{{ request('search') }}" style="border: none; background: none; outline: none; min-width: 200px;">
        </div>
        
        <button onclick="filterLedger()" style="background: var(--orange); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-filter"></i>Filter
        </button>
        
        @if($viewAll || $account)
        <button onclick="exportPDF()" style="background: #dc3545; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-file-pdf"></i>Export PDF
        </button>
        @endif
    </div>

    @if($viewAll)
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="background: var(--blue-dark); color: white; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div>
                <h3 style="color: var(--blue-dark); margin: 0; font-size: 1.25rem; font-weight: 600;">All Accounts Ledger</h3>
                <p style="color: #6c757d; margin: 0; font-size: 0.9rem;">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
            </div>
        </div>
    </div>
    
    @foreach($allAccountsData as $accountData)
    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 1.5rem; overflow: hidden;">
        <div style="background: var(--orange); color: white; padding: 1rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-folder"></i>
            {{ $accountData['account']->code }} - {{ $accountData['account']->name }}
        </div>
        <!-- Desktop Table -->
        <div class="desktop-table">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.9rem;">Date</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.9rem;">Description</th>
                        <th style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">Debit ($)</th>
                        <th style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">Credit ($)</th>
                        <th style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">Balance ($)</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $saldo = 0; 
                        $totalDebit = 0; 
                        $totalCredit = 0;
                    @endphp
                    @foreach($accountData['transactions'] as $transaction)
                    @php
                        $debitAmount = $transaction->debit;
                        $creditAmount = $transaction->credit;
                        
                        if($debitAmount > 0) {
                            $totalDebit += $debitAmount;
                            $saldo += $debitAmount;
                        }
                        
                        if($creditAmount > 0) {
                            $totalCredit += $creditAmount;
                            $saldo -= $creditAmount;
                        }
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f3f4;">
                        <td style="padding: 0.75rem; font-size: 0.9rem;">{{ $transaction->transaction_date->format('d-M') }}</td>
                        <td style="padding: 0.75rem; font-size: 0.9rem;">-</td>
                        <td style="padding: 0.75rem; text-align: right; color: #28a745; font-size: 0.9rem;">
                            {{ $debitAmount > 0 ? number_format($debitAmount, 0, '.', ',') : '' }}
                        </td>
                        <td style="padding: 0.75rem; text-align: right; color: #dc3545; font-size: 0.9rem;">
                            {{ $creditAmount > 0 ? number_format($creditAmount, 0, '.', ',') : '' }}
                        </td>
                        <td style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">
                            {{ number_format(abs($saldo), 0, '.', ',') }}
                        </td>
                    </tr>
                    @endforeach
                    <tr style="background: #f8f9fa; font-weight: 600;">
                        <td colspan="2" style="padding: 0.75rem; text-align: right; font-size: 0.9rem;">TOTAL:</td>
                        <td style="padding: 0.75rem; text-align: right; color: #28a745; font-size: 0.9rem;">${{ number_format($totalDebit, 0, '.', ',') }}</td>
                        <td style="padding: 0.75rem; text-align: right; color: #dc3545; font-size: 0.9rem;">${{ number_format($totalCredit, 0, '.', ',') }}</td>
                        <td style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">
                            @if($saldo > 0)
                                {{ number_format($saldo, 0, '.', ',') }} (debit)
                            @elseif($saldo < 0)
                                {{ number_format(abs($saldo), 0, '.', ',') }} (credit)
                            @else
                                0
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="mobile-cards" style="display: none;">
            @php 
                $saldo = 0; 
                $totalDebit = 0; 
                $totalCredit = 0;
            @endphp
            @foreach($accountData['transactions'] as $transaction)
            @php
                $debitAmount = $transaction->debit;
                $creditAmount = $transaction->credit;
                
                if($debitAmount > 0) {
                    $totalDebit += $debitAmount;
                    $saldo += $debitAmount;
                }
                
                if($creditAmount > 0) {
                    $totalCredit += $creditAmount;
                    $saldo -= $creditAmount;
                }
            @endphp
            <div style="padding: 1.5rem; border-bottom: 1px solid #f1f3f4; background: white;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 0.5rem 0; color: var(--blue-dark); font-weight: 600;">{{ $transaction->transaction_date->format('d M Y') }}</h4>
                        <p style="margin: 0; color: #6c757d; font-size: 0.9rem;">{{ $accountData['account']->code }} - {{ $accountData['account']->name }}</p>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 1rem; font-weight: bold; color: var(--blue-dark); margin-bottom: 0.25rem;">
                            Balance: ${{ number_format(abs($saldo), 0, '.', ',') }}
                        </div>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div style="background: {{ $debitAmount > 0 ? 'rgba(40,167,69,0.1)' : '#f8f9fa' }}; padding: 1rem; border-radius: 8px; border-left: 4px solid {{ $debitAmount > 0 ? '#28a745' : '#e9ecef' }};">
                        <div style="font-weight: 500; color: #28a745; margin-bottom: 0.5rem; font-size: 0.9rem;">DEBIT</div>
                        <div style="font-size: 1.1rem; font-weight: bold; color: {{ $debitAmount > 0 ? '#28a745' : '#6c757d' }};">
                            {{ $debitAmount > 0 ? '$' . number_format($debitAmount, 0, '.', ',') : '-' }}
                        </div>
                    </div>
                    <div style="background: {{ $creditAmount > 0 ? 'rgba(220,53,69,0.1)' : '#f8f9fa' }}; padding: 1rem; border-radius: 8px; border-left: 4px solid {{ $creditAmount > 0 ? '#dc3545' : '#e9ecef' }};">
                        <div style="font-weight: 500; color: #dc3545; margin-bottom: 0.5rem; font-size: 0.9rem;">CREDIT</div>
                        <div style="font-size: 1.1rem; font-weight: bold; color: {{ $creditAmount > 0 ? '#dc3545' : '#6c757d' }};">
                            {{ $creditAmount > 0 ? '$' . number_format($creditAmount, 0, '.', ',') : '-' }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            <div style="background: #f8f9fa; padding: 1.5rem; font-weight: 600;">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; text-align: center;">
                    <div>
                        <div style="color: #28a745; font-size: 1.1rem; margin-bottom: 0.25rem;">Total Debit</div>
                        <div style="color: #28a745; font-size: 1.2rem; font-weight: bold;">${{ number_format($totalDebit, 0, '.', ',') }}</div>
                    </div>
                    <div>
                        <div style="color: #dc3545; font-size: 1.1rem; margin-bottom: 0.25rem;">Total Credit</div>
                        <div style="color: #dc3545; font-size: 1.2rem; font-weight: bold;">${{ number_format($totalCredit, 0, '.', ',') }}</div>
                    </div>
                    <div>
                        <div style="color: var(--blue-dark); font-size: 1.1rem; margin-bottom: 0.25rem;">Final Balance</div>
                        <div style="color: var(--blue-dark); font-size: 1.2rem; font-weight: bold;">${{ number_format(abs($saldo), 0, '.', ',') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    
    @elseif($account)
    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="background: var(--blue-dark); color: white; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div>
                <h3 style="color: var(--blue-dark); margin: 0; font-size: 1.25rem; font-weight: 600;">{{ $account->code }} - {{ $account->name }}</h3>
                <p style="color: #6c757d; margin: 0; font-size: 0.9rem;">{{ ucwords(str_replace('_', ' ', $account->subtype)) }}</p>
            </div>
        </div>
    </div>

    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="background: var(--orange); color: white; padding: 1rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-folder"></i>
            {{ $account->code }} - {{ $account->name }}
        </div>
        <!-- Desktop Table -->
        <div class="desktop-table">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.9rem;">Date</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.9rem;">Description</th>
                        <th style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">Debit ($)</th>
                        <th style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">Credit ($)</th>
                        <th style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">Balance ($)</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $saldo = 0; 
                        $totalDebit = 0; 
                        $totalCredit = 0;
                    @endphp
                    @forelse($transactions as $transaction)
                    @php
                        $debitAmount = $transaction->debit;
                        $creditAmount = $transaction->credit;
                        
                        if($debitAmount > 0) {
                            $totalDebit += $debitAmount;
                            $saldo += $debitAmount;
                        }
                        
                        if($creditAmount > 0) {
                            $totalCredit += $creditAmount;
                            $saldo -= $creditAmount;
                        }
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f3f4;">
                        <td style="padding: 0.75rem; font-size: 0.9rem;">{{ $transaction->transaction_date->format('d-M') }}</td>
                        <td style="padding: 0.75rem; font-size: 0.9rem;">-</td>
                        <td style="padding: 0.75rem; text-align: right; color: #28a745; font-size: 0.9rem;">
                            {{ $debitAmount > 0 ? number_format($debitAmount, 0, '.', ',') : '' }}
                        </td>
                        <td style="padding: 0.75rem; text-align: right; color: #dc3545; font-size: 0.9rem;">
                            {{ $creditAmount > 0 ? number_format($creditAmount, 0, '.', ',') : '' }}
                        </td>
                        <td style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">
                            {{ number_format(abs($saldo), 0, '.', ',') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 2rem; text-align: center; color: #6c757d;">No transactions for this account</td>
                    </tr>
                    @endforelse
                    @if($transactions->count() > 0)
                    <tr style="background: #f8f9fa; font-weight: 600;">
                        <td colspan="2" style="padding: 0.75rem; text-align: right; font-size: 0.9rem;">TOTAL:</td>
                        <td style="padding: 0.75rem; text-align: right; color: #28a745; font-size: 0.9rem;">${{ number_format($totalDebit, 0, '.', ',') }}</td>
                        <td style="padding: 0.75rem; text-align: right; color: #dc3545; font-size: 0.9rem;">${{ number_format($totalCredit, 0, '.', ',') }}</td>
                        <td style="padding: 0.75rem; text-align: right; font-weight: 600; font-size: 0.9rem;">
                            @if($saldo > 0)
                                {{ number_format($saldo, 0, '.', ',') }} (debit)
                            @elseif($saldo < 0)
                                {{ number_format(abs($saldo), 0, '.', ',') }} (credit)
                            @else
                                0
                            @endif
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="mobile-cards" style="display: none;">
            @php 
                $saldo = 0; 
                $totalDebit = 0; 
                $totalCredit = 0;
            @endphp
            @forelse($transactions as $transaction)
            @php
                $debitAmount = $transaction->debit;
                $creditAmount = $transaction->credit;
                
                if($debitAmount > 0) {
                    $totalDebit += $debitAmount;
                    $saldo += $debitAmount;
                }
                
                if($creditAmount > 0) {
                    $totalCredit += $creditAmount;
                    $saldo -= $creditAmount;
                }
            @endphp
            <div style="padding: 1.5rem; border-bottom: 1px solid #f1f3f4; background: white;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 0.5rem 0; color: var(--blue-dark); font-weight: 600;">{{ $transaction->transaction_date->format('d M Y') }}</h4>
                        <p style="margin: 0; color: #6c757d; font-size: 0.9rem;">{{ $account->code }} - {{ $account->name }}</p>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 1rem; font-weight: bold; color: var(--blue-dark); margin-bottom: 0.25rem;">
                            Balance: ${{ number_format(abs($saldo), 0, '.', ',') }}
                        </div>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div style="background: {{ $debitAmount > 0 ? 'rgba(40,167,69,0.1)' : '#f8f9fa' }}; padding: 1rem; border-radius: 8px; border-left: 4px solid {{ $debitAmount > 0 ? '#28a745' : '#e9ecef' }};">
                        <div style="font-weight: 500; color: #28a745; margin-bottom: 0.5rem; font-size: 0.9rem;">DEBIT</div>
                        <div style="font-size: 1.1rem; font-weight: bold; color: {{ $debitAmount > 0 ? '#28a745' : '#6c757d' }};">
                            {{ $debitAmount > 0 ? '$' . number_format($debitAmount, 0, '.', ',') : '-' }}
                        </div>
                    </div>
                    <div style="background: {{ $creditAmount > 0 ? 'rgba(220,53,69,0.1)' : '#f8f9fa' }}; padding: 1rem; border-radius: 8px; border-left: 4px solid {{ $creditAmount > 0 ? '#dc3545' : '#e9ecef' }};">
                        <div style="font-weight: 500; color: #dc3545; margin-bottom: 0.5rem; font-size: 0.9rem;">CREDIT</div>
                        <div style="font-size: 1.1rem; font-weight: bold; color: {{ $creditAmount > 0 ? '#dc3545' : '#6c757d' }};">
                            {{ $creditAmount > 0 ? '$' . number_format($creditAmount, 0, '.', ',') : '-' }}
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="padding: 3rem; text-align: center; color: #6c757d;">
                <i class="fas fa-book-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                <h3 style="margin: 0 0 0.5rem 0;">No transactions found</h3>
                <p style="margin: 0;">No transactions recorded for this account in the selected period</p>
            </div>
            @endforelse
            @if($transactions->count() > 0)
            <div style="background: #f8f9fa; padding: 1.5rem; font-weight: 600;">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; text-align: center;">
                    <div>
                        <div style="color: #28a745; font-size: 1.1rem; margin-bottom: 0.25rem;">Total Debit</div>
                        <div style="color: #28a745; font-size: 1.2rem; font-weight: bold;">${{ number_format($totalDebit, 0, '.', ',') }}</div>
                    </div>
                    <div>
                        <div style="color: #dc3545; font-size: 1.1rem; margin-bottom: 0.25rem;">Total Credit</div>
                        <div style="color: #dc3545; font-size: 1.2rem; font-weight: bold;">${{ number_format($totalCredit, 0, '.', ',') }}</div>
                    </div>
                    <div>
                        <div style="color: var(--blue-dark); font-size: 1.1rem; margin-bottom: 0.25rem;">Final Balance</div>
                        <div style="color: var(--blue-dark); font-size: 1.2rem; font-weight: bold;">${{ number_format(abs($saldo), 0, '.', ',') }}</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @else
    <div style="background: white; padding: 3rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-book" style="font-size: 3rem; color: #6c757d; margin-bottom: 1rem;"></i>
        <h3 style="color: #6c757d; margin-bottom: 0.5rem;">Select Account</h3>
        <p style="color: #6c757d;">Please select an account from the dropdown above to view the ledger</p>
    </div>
    @endif

    <style>
        @media (max-width: 768px) {
            .desktop-table { display: none !important; }
            .mobile-cards { display: block !important; }
        }
    </style>

    <script>
        function filterLedger() {
            const accountId = document.getElementById('accountSelect').value;
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            const search = document.getElementById('searchInput').value;
            
            const params = new URLSearchParams();
            params.append('month', month);
            params.append('year', year);
            if (search) params.append('search', search);
            
            if (accountId === 'all') {
                params.append('view_all', '1');
            } else {
                params.append('account_id', accountId);
            }
            
            window.location.href = `{{ route('laporan.ledger') }}?${params.toString()}`;
        }
        
        // Search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterLedger();
            }
        });
        
        function exportPDF() {
            const accountId = document.getElementById('accountSelect').value;
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            
            if (accountId === 'all') {
                window.open(`{{ route('laporan.ledger.pdf') }}?view_all=1&month=${month}&year=${year}`, '_blank');
            } else {
                window.open(`{{ route('laporan.ledger.pdf') }}?account_id=${accountId}&month=${month}&year=${year}`, '_blank');
            }
        }
    </script>
</x-layouts.app>