<table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
    <thead>
        <tr>
            <th class="text-center"></th>
            <th> Date</th>
            <th>Total Invoice</th>
            <th>Total Payable</th>
            <th>Total discout</th>
            <th>Total paid</th>
            <th>Total due</th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($bill_list))
            @foreach ($bill_list as $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ date('d M,Y', strtotime($row->date)) }}</td>
                    <td>{{ $row->total_bill }}</td>
                    <td>{{ $row->sub_total }}</td>
                    <td>{{ $row->t_discount }}</td>
                    <td>{{ $row->t_paid }}</td>
                    <td>{{ $row->sub_total - $row->t_discount - $row->t_paid }}
                    </td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
