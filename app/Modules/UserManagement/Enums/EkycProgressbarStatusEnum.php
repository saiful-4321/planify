<?php

namespace App\Modules\UserManagement\Enums;

use App\Modules\Main\Enums\BaseEnum;

class EkycProgressbarStatusEnum extends BaseEnum
{
    const Pending = "Pending";
    const Inprogress = "Inprogress";
    const Completed = "Completed";
}
