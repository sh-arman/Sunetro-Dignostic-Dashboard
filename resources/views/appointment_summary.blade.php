<table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
    <thead>
        <tr>
            <th class="text-center"></th>
            <th>Appointment Date</th>
            <th>Doctor Name</th>
            <th>Total Appointment</th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($appointment))
            @foreach ($appointment as $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ date('d M,Y', strtotime($row->app_date)) }}</td>
                    <td>{{ $row->doctor_details->doctor_name }}</td>
                    <td> {{ $row->total }}</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
