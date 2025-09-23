<x-layouts.app title="General Journal">
    <!-- Breadcrumbs -->
    <div style="margin-bottom: 1rem;">
        <nav style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #6c757d;">
            <a href="{{ route('dashboard') }}" style="color: var(--blue-dark); text-decoration: none; display: flex; align-items: center; gap: 0.25rem;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <a href="{{ route('laporan') }}" style="color: var(--blue-dark); text-decoration: none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">Reports</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <span>General Journal</span>
        </nav>
    </div>
    
    <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 2rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); margin-bottom: 2rem; border: 1px solid rgba(255,255,255,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                    <a href="{{ route('laporan') }}" style="background: rgba(255,255,255,0.9); color: var(--blue-dark); border: none; padding: 0.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; display: flex; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h2 style="color: var(--blue-dark); font-weight: 700; margin: 0; font-size: 1.75rem;">General Journal</h2>
                </div>
                <p style="color: #6c757d; font-size: 1rem; margin: 0;">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
            </div>
        </div>
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: center;">
            <div style="display: flex; align-items: center; gap: 0.75rem; background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-calendar-alt" style="color: var(--blue-dark);"></i>
                <select id="monthSelect" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; font-weight: 500; background: #f8f9fa; transition: all 0.3s ease; min-width: 120px;" onfocus="this.style.borderColor='var(--blue-dark)'; this.style.background='white'" onblur="this.style.borderColor='#e9ecef'; this.style.background='#f8f9fa'">
                    @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endfor
                </select>
                <input type="number" id="yearSelect" value="{{ $year }}" min="2020" max="2030" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; width: 100px; font-weight: 500; background: #f8f9fa; transition: all 0.3s ease;" onfocus="this.style.borderColor='var(--blue-dark)'; this.style.background='white'" onblur="this.style.borderColor='#e9ecef'; this.style.background='#f8f9fa'">
            </div>
            <div style="display: flex; align-items: center; gap: 0.75rem; background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-search" style="color: var(--blue-dark);"></i>
                <input type="text" id="searchInput" placeholder="Search journal entries..." value="{{ request('search') }}" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; font-weight: 500; background: #f8f9fa; transition: all 0.3s ease; min-width: 200px;" onfocus="this.style.borderColor='var(--blue-dark)'; this.style.background='white'" onblur="this.style.borderColor='#e9ecef'; this.style.background='#f8f9fa'">
            </div>
            <button onclick="filterJournal()" style="background: linear-gradient(135deg, var(--orange), #e6741a); color: white; border: none; padding: 1rem 1.5rem; border-radius: 12px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 15px rgba(255,130,28,0.3); transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(255,130,28,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(255,130,28,0.3)'">
                <i class="fas fa-filter"></i>Filter
            </button>
            @if($transactions->count() > 0)
            <a href="{{ route('laporan.journal.pdf', ['month' => $month, 'year' => $year]) }}" style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border: none; padding: 1rem 1.5rem; border-radius: 12px; cursor: pointer; text-decoration: none; font-weight: 600; box-shadow: 0 4px 15px rgba(220,53,69,0.3); transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(220,53,69,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(220,53,69,0.3)'">
                <i class="fas fa-file-pdf"></i>Export PDF
            </a>
            @endif
        </div>
    </div>

    <div style="background: white; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); overflow: hidden; border: 1px solid rgba(0,0,0,0.05);">
        <!-- Desktop Table -->
        <div class="desktop-table">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <tr>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Date</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Account</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Description</th>
                        <th style="padding: 1rem; text-align: right; font-weight: 600;">Debit ($)</th>
                        <th style="padding: 1rem; text-align: right; font-weight: 600;">Credit ($)</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $totalDebit = 0; 
                        $totalCredit = 0;
                    @endphp
                    @forelse($transactions as $transaction)
                    @php
                        $debitAmount = $transaction->debit;
                        $creditAmount = $transaction->credit;
                        $totalDebit += $debitAmount;
                        $totalCredit += $creditAmount;
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f3f4; transition: background-color 0.2s ease;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 1rem;">{{ $transaction->transaction_date->format('d-M') }}</td>
                        <td style="padding: 1rem; font-weight: 500;">{{ $transaction->account ? $transaction->account->code . ' - ' . $transaction->account->name : 'No Account' }}</td>
                        <td style="padding: 1rem;">{{ $transaction->description }}</td>
                        <td style="padding: 1rem; text-align: right; color: #28a745; font-weight: 600;">
                            {{ $debitAmount > 0 ? number_format($debitAmount, 0, '.', ',') : '' }}
                        </td>
                        <td style="padding: 1rem; text-align: right; color: #dc3545; font-weight: 600;">
                            {{ $creditAmount > 0 ? number_format($creditAmount, 0, '.', ',') : '' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 3rem; text-align: center; color: #6c757d;">
                            <i class="fas fa-book" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <h3 style="margin: 0 0 0.5rem 0;">No journal entries found</h3>
                            <p style="margin: 0;">Journal entries will appear here when transactions are recorded</p>
                        </td>
                    </tr>
                    @endforelse
                    @if($transactions->count() > 0)
                    <tr style="background: #f8f9fa; font-weight: 600; border-top: 2px solid #dee2e6;">
                        <td colspan="3" style="padding: 1rem; text-align: right; font-size: 1.1rem;">TOTAL:</td>
                        <td style="padding: 1rem; text-align: right; color: #28a745; font-size: 1.1rem;">${{ number_format($totalDebit, 0, '.', ',') }}</td>
                        <td style="padding: 1rem; text-align: right; color: #dc3545; font-size: 1.1rem;">${{ number_format($totalCredit, 0, '.', ',') }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="mobile-cards" style="display: none;">
            @php 
                $totalDebit = 0; 
                $totalCredit = 0;
            @endphp
            @forelse($transactions as $transaction)
            @php
                $debitAmount = $transaction->debit;
                $creditAmount = $transaction->credit;
                $totalDebit += $debitAmount;
                $totalCredit += $creditAmount;
            @endphp
            <div style="padding: 1.5rem; border-bottom: 1px solid #f1f3f4; background: white;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 0.5rem 0; color: var(--blue-dark); font-weight: 600;">{{ $transaction->description }}</h4>
                        <p style="margin: 0; color: #6c757d; font-size: 0.9rem;">{{ $transaction->transaction_date->format('d M Y') }}</p>
                    </div>
                    <div style="text-align: right;">
                        @if($debitAmount > 0)
                        <div style="font-size: 1.25rem; font-weight: bold; color: #28a745; margin-bottom: 0.25rem;">
                            ${{ number_format($debitAmount, 0, '.', ',') }}
                        </div>
                        <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.7rem; text-transform: uppercase;">
                            DEBIT
                        </span>
                        @endif
                        @if($creditAmount > 0)
                        <div style="font-size: 1.25rem; font-weight: bold; color: #dc3545; margin-bottom: 0.25rem;">
                            ${{ number_format($creditAmount, 0, '.', ',') }}
                        </div>
                        <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.7rem; text-transform: uppercase;">
                            CREDIT
                        </span>
                        @endif
                    </div>
                </div>
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px;">
                    <div style="font-weight: 500; color: var(--blue-dark); margin-bottom: 0.5rem;">Account</div>
                    <div style="color: #6c757d; font-size: 0.9rem;">{{ $transaction->account ? $transaction->account->code . ' - ' . $transaction->account->name : 'No Account' }}</div>
                </div>
            </div>
            @empty
            <div style="padding: 3rem; text-align: center; color: #6c757d;">
                <i class="fas fa-book" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                <h3 style="margin: 0 0 0.5rem 0;">No journal entries found</h3>
                <p style="margin: 0;">Journal entries will appear here when transactions are recorded</p>
            </div>
            @endforelse
            @if($transactions->count() > 0)
            <div style="background: #f8f9fa; padding: 1.5rem; font-weight: 600; border-top: 2px solid #dee2e6;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 1.1rem; color: var(--blue-dark);">TOTAL:</span>
                    <div style="text-align: right;">
                        <div style="color: #28a745; font-size: 1.1rem; margin-bottom: 0.25rem;">Debit: ${{ number_format($totalDebit, 0, '.', ',') }}</div>
                        <div style="color: #dc3545; font-size: 1.1rem;">Credit: ${{ number_format($totalCredit, 0, '.', ',') }}</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($transactions->count() > 0)
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); padding: 2rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,62,127,0.15); margin-top: 2rem; border: 1px solid rgba(0,62,127,0.1); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, var(--blue-dark), #0056b3);"></div>
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
            <div style="background: linear-gradient(135deg, var(--blue-dark), #0056b3); color: white; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 4px 15px rgba(0,62,127,0.3);">⚖️</div>
            <div>
                <h3 style="color: var(--blue-dark); margin-bottom: 0.5rem; font-size: 1.5rem; font-weight: 700;">Journal Balance Check</h3>
                <p style="color: #6c757d; font-size: 1rem; margin: 0; font-weight: 500;">Accounting equation verification</p>
            </div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
            <div style="text-align: center; padding: 1rem; background: rgba(40,167,69,0.1); border-radius: 12px; border: 2px solid #28a745;">
                <div style="font-size: 1.5rem; font-weight: bold; color: #28a745; margin-bottom: 0.5rem;">${{ number_format($totalDebit, 0, '.', ',') }}</div>
                <div style="color: #28a745; font-weight: 600;">Total Debits</div>
            </div>
            <div style="text-align: center; padding: 1rem; background: rgba(220,53,69,0.1); border-radius: 12px; border: 2px solid #dc3545;">
                <div style="font-size: 1.5rem; font-weight: bold; color: #dc3545; margin-bottom: 0.5rem;">${{ number_format($totalCredit, 0, '.', ',') }}</div>
                <div style="color: #dc3545; font-weight: 600;">Total Credits</div>
            </div>
            <div style="text-align: center; padding: 1rem; background: {{ $totalDebit == $totalCredit ? 'rgba(40,167,69,0.1)' : 'rgba(220,53,69,0.1)' }}; border-radius: 12px; border: 2px solid {{ $totalDebit == $totalCredit ? '#28a745' : '#dc3545' }};">
                <div style="font-size: 1.5rem; font-weight: bold; color: {{ $totalDebit == $totalCredit ? '#28a745' : '#dc3545' }}; margin-bottom: 0.5rem;">
                    {{ $totalDebit == $totalCredit ? '✓ Balanced' : '✗ Unbalanced' }}
                </div>
                <div style="color: {{ $totalDebit == $totalCredit ? '#28a745' : '#dc3545' }}; font-weight: 600;">Status</div>
            </div>
        </div>
    </div>
    @endif

    <style>
        @media (max-width: 768px) {
            .desktop-table { display: none !important; }
            .mobile-cards { display: block !important; }
        }
    </style>

    <script>
        function filterJournal() {
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            const search = document.getElementById('searchInput').value;
            
            const params = new URLSearchParams();
            params.append('month', month);
            params.append('year', year);
            if (search) params.append('search', search);
            
            window.location.href = `{{ route('laporan.journal') }}?${params.toString()}`;
        }
        
        // Search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterJournal();
            }
        });
    </script>
</x-layouts.app>