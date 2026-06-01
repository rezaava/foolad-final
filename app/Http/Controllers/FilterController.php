<?php

namespace App\Http\Controllers;

use App\Models\Filter;
use App\Models\User;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    //
    public function filterUser(){
        return view('filter-user');
    }

    public function filterUserPost(Request $req){
        
        Filter::truncate();

        $filter = new Filter();

        $filter->name = 'age_start';
        $filter->value = $req->age_start ?? null;
        $filter->save();

        $filter1 = new Filter();

        $filter1->name = 'age_end';
        $filter1->value = $req->age_end ?? null;
        $filter1->save();

        $filter2 = new Filter();

        $filter2->name = 'score';
        $filter2->value = $req->score ?? null;
        $filter2->save();

        $filter3 = new Filter();

        $filter3->name = 'people';
        $filter3->value = $req->people ?? null;
        $filter3->save();

        $filter4 = new Filter();

        $filter4->name = 'gender1';
        $filter4->value = $req->gender1 ?? null;
        $filter4->save();

        $filter5 = new Filter();

        $filter5->name = 'gender2';
        $filter5->value = $req->gender2 ?? null;
        $filter5->save();

        $filter6 = new Filter();

        $filter6->name = 'marriage1';
        $filter6->value = $req->marriage1 ?? null;
        $filter6->save();

        $filter7 = new Filter();

        $filter7->name = 'marriage2';
        $filter7->value = $req->marriage2 ?? null;
        $filter7->save();

        $filter8 = new Filter();

        $filter8->name = 'religion1';
        $filter8->value = $req->religion1 ?? null;
        $filter8->save();

        $filter9 = new Filter();

        $filter9->name = 'religion2';
        $filter9->value = $req->religion2 ?? null;
        $filter9->save();

        $filter10 = new Filter();

        $filter10->name = 'religion3';
        $filter10->value = $req->religion3 ?? null;
        $filter10->save();

        $filter11 = new Filter();

        $filter11->name = 'degree';
        $filter11->value = $req->degree1 ?? null;
        $filter11->save();

        $filter12 = new Filter();

        $filter12->name = 'degree';
        $filter12->value = $req->degree2 ?? null;
        $filter12->save();

        $filter13 = new Filter();

        $filter13->name = 'degree';
        $filter13->value = $req->degree3 ?? null;
        $filter13->save();

        $filter14 = new Filter();

        $filter14->name = 'degree';
        $filter14->value = $req->degree4 ?? null;
        $filter14->save();

        $filter15 = new Filter();

        $filter15->name = 'degree';
        $filter15->value = $req->degree5 ?? null;
        $filter15->save();

        $filter16 = new Filter();

        $filter16->name = 'military1';
        $filter16->value = $req->military1 ?? null;
        $filter16->save();

        $filter17 = new Filter();

        $filter17->name = 'military2';
        $filter17->value = $req->military2 ?? null;
        $filter17->save();

        $filter18 = new Filter();

        $filter18->name = 'military3';
        $filter18->value = $req->military3 ?? null;
        $filter18->save();

        $filter19 = new Filter();

        $filter19->name = 'health1';
        $filter19->value = $req->health1 ?? null;
        $filter19->save();

        $filter20 = new Filter();

        $filter20->name = 'health2';
        $filter20->value = $req->health2 ?? null;
        $filter20->save();

        $filter21 = new Filter();

        $filter21->name = 'health3';
        $filter21->value = $req->health3 ?? null;
        $filter21->save();

        $filter22 = new Filter();

        $filter22->name = 'health4';
        $filter22->value = $req->health4 ?? null;
        $filter22->save();

        $filter23 = new Filter();

        $filter23->name = 'health5';
        $filter23->value = $req->health5 ?? null;
        $filter23->save();
        
        

        return redirect()->back();
    }

    public function rejectUser(){
        $users = User::where('status' , 4)->get();
        return view('reject-user' , compact('users'));
    }
}
