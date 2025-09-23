<x-layouts.app title="Jurnal Umum">
<div style="padding: 2rem; background: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 1400px; margin: 0 auto;">
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="color: var(--blue-dark); font-weight: 600; margin-bottom: 0.5rem;">Jurnal Umum</h1>
                <p style="color: #6c757d;">General Journal - Double Entry Bookkeeping</p>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <select id="monthFilter" style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px;">
                    <option value="">All Months</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}" {{ date('m') == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                        </option>
                    @endfor
                </select>
                <input type="number" id="yearFilter" value="{{ date('Y') }}" min="2000" max="2100" style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; width: 100px;">
            </div>
        </div>

        @if($journalEntries->count() > 0)
        <!-- Journal Title -->
        <div style="text-align: center; margin-bottom: 1rem;">
            <h2 style="background: #ffff00; color: black; padding: 0.5rem; margin: 0; border: 2px solid black; font-weight: bold;">Jurnal Umum - Perusahaan Jasa (Januari 2025)</h2>
        </div>
        
        <!-- Journal Entries Table -->
        <div style="background: white; border: 2px solid black; overflow: hidden; margin-bottom: 2rem;">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                    <thead style="background: #ffff00; color: black; border: 2px solid black;">
                        <tr>
                            <th style="padding: 0.5rem; text-align: center; font-weight: 600; border: 1px solid black;">Tanggal</th>
                            <th style="padding: 0.5rem; text-align: center; font-weight: 600; border: 1px solid black;">No. Bukti Transaksi</th>
                            <th style="padding: 0.5rem; text-align: center; font-weight: 600; border: 1px solid black;">Kode Akun</th>
                            <th style="padding: 0.5rem; text-align: center; font-weight: 600; border: 1px solid black;">Keterangan</th>
                            <th style="padding: 0.5rem; text-align: center; font-weight: 600; border: 1px solid black;">Debit (Rp)</th>
                            <th style="padding: 0.5rem; text-align: center; font-weight: 600; border: 1px solid black;">Kredit (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($journalEntries as $entry)
                            @foreach($entry->ledgerEntries as $index => $ledger)
                            <tr style="border: 1px solid black;">
                                @if($index === 0)
                                <td style="padding: 0.5rem; text-align: center; border: 1px solid black;">{{ $entry->entry_date->format('d-M') }}</td>
                                <td style="padding: 0.5rem; text-align: center; border: 1px solid black;"></td>
                                @else
                                <td style="padding: 0.5rem; border: 1px solid black;"></td>
                                <td style="padding: 0.5rem; border: 1px solid black;"></td>
                                @endif
                                <td style="padding: 0.5rem; text-align: center; border: 1px solid black; font-weight: 600;">
                                    {{ $ledger->account ? $ledger->account->code : 'N/A' }}
                                </td>
                                <td style="padding: 0.5rem; border: 1px solid black; {{ $ledger->debit_amount > 0 ? '' : 'padding-left: 1rem;' }}">
                                    {{ $ledger->account ? $ledger->account->name : 'No Account' }}
                                </td>
                                <td style="padding: 0.5rem; text-align: right; border: 1px solid black;">
                                    {{ $ledger->debit_amount > 0 ? number_format($ledger->debit_amount, 0, ',', '.') : '' }}
                                </td>
                                <td style="padding: 0.5rem; text-align: right; border: 1px solid black;">
                                    {{ $ledger->credit_amount > 0 ? number_format($ledger->credit_amount, 0, ',', '.') : '' }}
                                </td>
                            </tr>
                            @endforeach

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div style="display: flex; justify-content: center;">
            {{ $journalEntries->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 4rem; text-align: center;">
            <div style="color: #6c757d; font-size: 3rem; margin-bottom: 1rem;">
                <i class="fas fa-book-open"></i>
            </div>
            <h3 style="color: var(--blue-dark); margin-bottom: 1rem;">No Journal Entries Found</h3>
            <p style="color: #6c757d; margin-bottom: 2rem;">Start by adding some transactions to see journal entries here.</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('pemasukan') }}" style="background: #28a745; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Add Income
                </a>
                <a href="{{ route('pengeluaran') }}" style="background: #dc3545; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-plus"></i> Add Expense
                </a>
            </div>
        </div>
        @endif
    </div>

    <script>
        // Filter functionality
        document.getElementById('monthFilter').addEventListener('change', filterEntries);
        document.getElementById('yearFilter').addEventListener('input', filterEntries);
        
        function filterEntries() {
            const selectedMonth = document.getElementById('monthFilter').value;
            const selectedYear = document.getElementById('yearFilter').value;
            
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (row.children.length > 1) {
                    const dateCell = row.children[0];
                    if (dateCell && dateCell.textContent.trim()) {
                        const dateText = dateCell.textContent.trim();
                        const matchesFilter = checkDateMatch(dateText, selectedMonth, selectedYear);
                        
                        // Show/hide the entire journal entry group
                        let currentRow = row;
                        while (currentRow && !currentRow.nextElementSibling?.children[0]?.textContent.trim()) {
                            currentRow.style.display = matchesFilter ? '' : 'none';
                            currentRow = currentRow.nextElementSibling;
                            if (currentRow && currentRow.children.length === 1) {
                                currentRow.style.display = matchesFilter ? '' : 'none';
                                break;
                            }
                        }
                        row.style.display = matchesFilter ? '' : 'none';
                    }
                } else {
                    // This is a separator row, handle based on previous row visibility
                    const prevRow = row.previousElementSibling;
                    if (prevRow) {
                        row.style.display = prevRow.style.display;
                    }
                }
            });
        }
        
        function checkDateMatch(dateText, selectedMonth, selectedYear) {
            if (!selectedMonth && !selectedYear) return true;
            
            // Parse date format "dd/mm/yyyy"
            const dateParts = dateText.split('/');
            if (dateParts.length !== 3) return true;
            
            const [day, month, year] = dateParts;
            
            let matchesMonth = true;
            let matchesYear = true;
            
            if (selectedMonth) {
                matchesMonth = month === selectedMonth;
            }
            
            if (selectedYear) {
                matchesYear = year === selectedYear;
            }
            
            return matchesMonth && matchesYear;
        }
    </script>
</div>
</x-layouts.app>