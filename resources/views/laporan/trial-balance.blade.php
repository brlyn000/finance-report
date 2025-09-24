<x-layouts.app title="Trial Balance">
    <div style="margin-bottom: 1rem;">
        <nav style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #6c757d;">
            <a href="{{ route('dashboard') }}" style="color: var(--blue-dark); text-decoration: none; display: flex; align-items: center; gap: 0.25rem;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <a href="{{ route('laporan') }}" style="color: var(--blue-dark); text-decoration: none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">Reports</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <span>Trial Balance</span>
        </nav>
    </div>
    
    <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 2rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                    <a href="{{ route('laporan') }}" style="background: rgba(255,255,255,0.9); color: var(--blue-dark); border: none; padding: 0.5rem; border-radius: 8px; cursor: pointer; text-decoration: none; display: flex; align-items: center;">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h2 style="color: var(--blue-dark); font-weight: 700; margin: 0; font-size: 1.75rem;">Trial Balance</h2>
                </div>
                <p style="color: #6c757d; font-size: 1rem; margin: 0;">{{ date('d F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
            </div>
        </div>
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: center;">
            <div style="display: flex; align-items: center; gap: 0.75rem; background: white; padding: 1rem; border-radius: 12px;">
                <i class="fas fa-calendar-alt" style="color: var(--blue-dark);"></i>
                <select id="monthSelect" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; min-width: 120px;">
                    @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endfor
                </select>
                <input type="number" id="yearSelect" value="{{ $year }}" min="2020" max="2030" style="padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 10px; width: 100px;">
            </div>
            <button onclick="filterTrialBalance()" style="background: linear-gradient(135deg, var(--orange), #e6741a); color: white; border: none; padding: 1rem 1.5rem; border-radius: 12px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-filter"></i> Filter
            </button>
            @if(count($trialBalanceData) > 0)
            <a href="{{ route('laporan.trial-balance.pdf', ['month' => $month, 'year' => $year]) }}" style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border: none; padding: 1rem 1.5rem; border-radius: 12px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
            @endif
        </div>
    </div>

    <div style="background: white; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 2rem; text-align: center; border-bottom: 2px solid #e9ecef;">
            <h3 style="color: var(--blue-dark); margin: 0; font-size: 1.5rem;">Neraca Saldo (Trial Balance)</h3>
            <p style="color: #6c757d; margin: 0.5rem 0 0 0;">{{ date('d F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
        </div>
        
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                <tr>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">No. Akun</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Akun</th>
                    <th style="padding: 1rem; text-align: right; font-weight: 600;">Debit ($)</th>
                    <th style="padding: 1rem; text-align: right; font-weight: 600;">Credit ($)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trialBalanceData as $data)
                <tr style="border-bottom: 1px solid #f1f3f4;">
                    <td style="padding: 1rem;">{{ $data['account']->code }}</td>
                    <td style="padding: 1rem; font-weight: 500;">{{ $data['account']->name }}</td>
                    <td style="padding: 1rem; text-align: right; color: #28a745; font-weight: 600;">
                        {{ $data['debit'] > 0 ? number_format($data['debit'], 0, '.', ',') : '' }}
                    </td>
                    <td style="padding: 1rem; text-align: right; color: #dc3545; font-weight: 600;">
                        {{ $data['credit'] > 0 ? number_format($data['credit'], 0, '.', ',') : '' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding: 3rem; text-align: center; color: #6c757d;">
                        <i class="fas fa-balance-scale" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <h3 style="margin: 0 0 0.5rem 0;">No trial balance data found</h3>
                        <p style="margin: 0;">Trial balance will appear here when transactions are recorded</p>
                    </td>
                </tr>
                @endforelse
                @if(count($trialBalanceData) > 0)
                <tr style="background: #f8f9fa; font-weight: 600; border-top: 2px solid #dee2e6;">
                    <td colspan="2" style="padding: 1rem; text-align: right; font-size: 1.1rem;">TOTAL:</td>
                    <td style="padding: 1rem; text-align: right; color: #28a745; font-size: 1.1rem;">${{ number_format($totalDebit, 0, '.', ',') }}</td>
                    <td style="padding: 1rem; text-align: right; color: #dc3545; font-size: 1.1rem;">${{ number_format($totalCredit, 0, '.', ',') }}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    @if(count($trialBalanceData) > 0)
    <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); padding: 2rem; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,62,127,0.15); margin-top: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
            <div style="background: linear-gradient(135deg, var(--blue-dark), #0056b3); color: white; width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">⚖️</div>
            <div>
                <h3 style="color: var(--blue-dark); margin-bottom: 0.5rem; font-size: 1.5rem; font-weight: 700;">Balance Verification</h3>
                <p style="color: #6c757d; font-size: 1rem; margin: 0;">Trial balance equation check</p>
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

    <script>
        function filterTrialBalance() {
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            
            const params = new URLSearchParams();
            params.append('month', month);
            params.append('year', year);
            
            window.location.href = `{{ route('laporan.trial-balance') }}?${params.toString()}`;
        }
    </script>
</x-layouts.app>