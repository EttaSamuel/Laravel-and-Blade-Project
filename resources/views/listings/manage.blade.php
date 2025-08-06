<x-layout>
    <table>
        <tbody>
            @unless ($listings->isEmpty())
             @foreach ($listings as $listing)
                <tr>
                    <td>

                    </td>
                </tr>
             @endforeach
             @else 
            <tr>
                <td>
                    <p>No Listings Found</p>
                </td>
            @endunless
        </tbody>
    </table>
</x-layout>