<x-layouts.app title="Daily Collection Report">

    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">
            Daily Collection Report
        </h1>

        <!-- Date Picker Form -->
        <form method="GET"
              action="{{ route('reports.daily-collection') }}"
              class="mb-6 flex flex-wrap items-end gap-4">

            <div>
                <label for="date"
                       class="block font-medium mb-2">
                    Select Date
                </label>

                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ $date }}"
                    required
                    class="border rounded-lg px-4 py-2"
                >
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                Generate Report
            </button>

        </form>

        <!-- Report Table -->
        @if($date)

            <h2 class="text-lg font-semibold mb-4">
                Collection Report for
                {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full border-collapse border border-gray-400">

                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-400 p-3 text-left">
                                TIME
                            </th>

                            <th class="border border-gray-400 p-3 text-left">
                                DEBTOR NAME
                            </th>

                            <th class="border border-gray-400 p-3 text-left">
                                AMOUNT
                            </th>

                            <th class="border border-gray-400 p-3 text-left">
                                PAYMENT ALLOCATION
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            @php
                                $firstAllocation = $payment->paidPaymentSchedules->first();

                                $debtor = $firstAllocation?->paymentSchedule?->loan?->debtor;
                            @endphp

                            <tr>

                                <td class="border border-gray-400 p-3">
                                    {{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i A') }}
                                </td>

                                <td class="border border-gray-400 p-3">
                                    {{ $debtor
                                        ? strtoupper($debtor->fname . ' ' . $debtor->lname)
                                        : 'N/A' }}
                                </td>

                                <td class="border border-gray-400 p-3">
                                    {{ number_format($payment->amount, 2) }}
                                </td>

                                <td class="border border-gray-400 p-3">

                                    @forelse($payment->paidPaymentSchedules as $allocation)

                                        @php
                                            $schedule = $allocation->paymentSchedule;
                                        @endphp

                                        @if($schedule)

                                            <div>
                                                {{ \Carbon\Carbon::parse($schedule->date)->format('M Y') }}
                                                {{ number_format($allocation->amount, 2) }}
                                                Bal:
                                                {{ number_format($schedule->balance, 2) }}
                                            </div>

                                        @endif

                                    @empty

                                        No payment allocation recorded.

                                    @endforelse

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="border border-gray-400 p-4 text-center">
                                    No payments received on the selected date.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @endif

    </div>

</x-layouts.app>