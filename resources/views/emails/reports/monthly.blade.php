@component('mail::message')
# Monthly Revenue Report

Here is the summary for **{{ $start->format('F Y') }}**:

- Start Date: {{ $start->toDateString() }}
- End Date: {{ $end->toDateString() }}
- Total Revenue: **${{ number_format($totalRevenue, 2) }}**

Thanks,
{{ config('app.name') }}
@endcomponent
