@component('mail::message')
# Bill Payment Confirmation

Hello {{ $flat->owner_name ?? 'Owner' }},

Your bill payment details:

- **Flat:** {{ $flat->flat_number }}
- **Category:** {{ $categorie->name }}
- **Total Amount:** {{ $total_amount }}
- **Paid Amount:** {{ $paid_amount }}
- **Due Amount:** {{ $due_amount }}
- **Status:** {{ $status }}
- **Date:** {{ $date }}

Thanks
@endcomponent