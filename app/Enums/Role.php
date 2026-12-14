<?php

namespace App\Enums;

enum Role: string
{
    case Employee = 'employee';
    case Technician = 'technician';
    case TeamLead = 'team_lead';
    case Admin = 'admin';
    case Management = 'management';


}
