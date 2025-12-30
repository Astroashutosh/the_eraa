<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class InactiveUsersExport implements  FromCollection , WithHeadings , ShouldAutoSize
{
     /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::select('id','username','first_name','last_name','email','phone_no','address','balance')->whereNotIn('id',[1])->where('status',0)->get();
    }


     public function headings(): array
    {
        return [
            'id',
            'username',
            'first_name',
            'last_name',
            'email',
            'phone_no',
            'address',
            'balances',
        ];
    }
}
