<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class TopLeadersExport implements FromCollection , WithHeadings , ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::select('id','username','first_name','last_name','direct_buissness','direct_users')->where('direct_buissness','>=',10000)->where('direct_users','>=',10)->orderBy('id','desc')->get();
    }


     public function headings(): array
    {
        return [
            'id',
            'username',
            'first_name',
            'last_name',
            'direct_buissness',
            'direct_users',
        ];
    }
}
