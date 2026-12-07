<?php
$has_ded_status = 'disabled';
$unplannable_check = 'disabled';
$has_hw_set = 'disabled';

if (in_array('SCM Cap Planning', $_SESSION['EMP_USER_GROUP']) || count($_SESSION['EMP_USER_GROUP']) == 0) {
    $has_ded_status = '';
}

if (in_array('SCM Cap Planning', $_SESSION['EMP_USER_GROUP']) || count($_SESSION['EMP_USER_GROUP']) == 0) {
    $unplannable_check = '';
}

if (in_array('HW Planning', $_SESSION['EMP_USER_GROUP']) || count($_SESSION['EMP_USER_GROUP']) == 0) {
    $has_hw_set = '';
}

$orig_prio_arr = [];

foreach ($test as $key => $t) {
    if ($t['RTE_ID'] == $ded_data['SAP_RTE_ID'] && $t['STEP'] == $ded_data['STEP_NM']) {
        array_push($orig_prio_arr, (int)$t['ORIG_PRIO']);
    }
}

$new_orig_prio = (isset($ded_data['ORIG_PRIO']) && $ded_data['ORIG_PRIO'] != "" && $ded_data['ORIG_PRIO'] != "") ? $ded_data['ORIG_PRIO'] : max($orig_prio_arr) + 10;

$row_disabled_paded = ($ded_data['ENGR_TESTER'] == null || $ded_data['ENGR_HANDLER'] == null || $ded_data['ENGR_TESTER'] == "NONE" || $ded_data['ENGR_HANDLER'] == "NONE") ? 'style="pointer-events: none!important; opacity: 0.6!important;"' : '';

// 2026-12-04 RM [AI-generated] TEST_TIME / INDEX_TIME already hold TTPI / INDX (live rates from TOP_SECTION, or saved table cols 5 / 7), so no * UTPI.
// was round($ded_data['TEST_TIME'], 2) * $ded_data['UTPI'] and round($ded_data['INDEX_TIME'], 2) * $ded_data['UTPI']
$ttpi_ded = round($ded_data['TEST_TIME'], 2);
$indxpi_ded = round($ded_data['INDEX_TIME'], 2);

// 2026-12-04 RM [AI-generated] admin flags from TOP_SECTION DEDICATION_LIVE_OVERLAY (shown under the row menu button)
$ded_flags = '';
if (isset($ded_data['LIVE_STATUS']) && $ded_data['LIVE_STATUS'] == 'STALE') {
    $ded_flags .= '<br><span class="badge text-bg-danger" title="This ENG tester/handler is no longer in the planning data. Showing the rates saved with the dedication. Needs an administrator.">Stale &ndash; admin</span>';
}
if (!empty($ded_data['PRIMARY_CONFLICT'])) {
    $ded_flags .= '<br><span class="badge text-bg-warning" title="Saved as a PRIMARY dedication, but a newer primary was saved for this step. Shown as alternate. Needs an administrator.">Conflicting primary &ndash; admin</span>';
}
// 2026-12-04 RM [AI-generated] exclusive alternate (TOP_SECTION EXCLUSIVE_ALT): exclusive is ignored for alternates in timephasing instances
if (!empty($ded_data['EXCLUSIVE_ALT'])) {
    $ded_flags .= '<br><span class="badge text-bg-warning" title="Marked exclusive, but it is an alternate (exclusive needs primary). Exclusive is ignored in timephasing instances. Needs an administrator.">Exclusive alternate &ndash; admin</span>';
}

echo '<tr '.$row_disabled_paded.'>
        <td class="'.$cls.'">
            <button class="btn btn-primary btn-sm btn-dedication-table_source_'.$table_id.'" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-ellipsis-vertical"></i>
            </button>
            <ul class="dropdown-menu">
                <li>
                    <button type="button" class="dropdown-item text-secondary btn-sm dedication-config from-dedication" dedication-type="primary" table-id="table_primary_'.$table_id.'" '.$has_ded_status.'>
                        <i class="fa-solid fa-clone"></i> Dedications
                    </button>
                </li>
                <li>
                    <button type="button" class="dropdown-item text-secondary btn-sm dt-control" '.$has_hw_set.'>
                        <i class="fa-solid fa-microchip"></i> HW Set
                    </button>
                </li>
            </ul>'.$ded_flags.'
        </td>
        <td class="'.$cls.'">'.$ded_data['ENGR_TESTER'].'</td>
        <td class="'.$cls.'">'.$ded_data['ENGR_HANDLER'].'</td>
        <td class="'.$cls.'">'.$ded_data['TESTER'].'</td>
        <td class="'.$cls.'">'.$ded_data['HANDLER'].'</td>
        <td class="'.$cls.'">'.round($ttpi_ded, 2).'</td>
        <td class="'.$cls.'">'.$ded_data['UTPI'].'</td>
        <td class="'.$cls.'">'.round($indxpi_ded, 2).'</td>
        <td class="'.$cls.'">'.number_format((float)$ded_data['OEE'], 2, '.', '').'</td>
        <td class="'.$cls.'">'.round($ded_data['QC_FACTOR'], 3).'</td>
        <td class="'.$cls.'">'.round($ded_data['SPRINT_UPH'], 2).'</td>
        <td class="'.$cls.'">'.round($ded_data['UPH'], 2).'</td>
        <td class="'.$cls.'">
            <input part-flag-data="'.$part_flag.'" class="form-check-input unplannable-flag" atom-group="'.$ded_data['TESTER'].'|'.$ded_data['HANDLER'].'" 
            type="checkbox" value=\''.json_encode($ded_data).'\' '.$flag_status.' flag-type="'.$flag_type.'" '.$unplannable_check.'>
        </td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['HASH'].'</td>
        <td class="'.$cls.' '.$hide.'">'.$hardware_set.'</td>
        <td class="'.$cls.' '.$hide.'">'.$part_id.'</td>
        <td class="'.$cls.' '.$hide.'">table_primary_'.$table_id.'</td>
        <td class="'.$cls.' '.$hide.'">table_source_'.$table_id.'</td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['PRIO_CD'].'</td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['HW_SET_ID'].'</td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['ID'].'</td>
        <!-- 2026-12-04 RM [AI-generated] alternate dedication = IS_ALTERNATE (matches PLA-ALTERNATE-DEFAULT; HW Set reads this). was IS_PRIMARY -->
        <td class="'.$cls.' '.$hide.'">IS_ALTERNATE</td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['HW_SET_ID'].'</td>
        <td class="'.$cls.'"></td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['RES_SET_ID'].'</td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['ATOM_MASTER_ID'].'</td>
        <td class="'.$cls.' '.$hide.'">'.$part_flag.'</td>
        <td class="'.$cls.' '.$hide.'">DEDICATION</td>
        <td class="'.$cls.' '.$hide.'">'.$ded_data['DED_ID'].'</td>
        <td class="'.$cls.' '.$hide.'">'.$step_temp_arr[$step][0].'</td>
        <td class="'.$cls.' '.$hide.'">'.$new_orig_prio.'</td>
        <td class="'.$cls.' '.$hide.'">NOT_INSTANCE</td>
        <td class="'.$cls.' '.$hide.'">NOT_INSTANCE</td>
        <td class="'.$cls.' '.$hide.'">'.$res_area_arr[0].'</td>
        <!-- 2026-10-08 RM (AI: Claude Code) [AI-generated]: TD EFF / WFR IDX % (cols 34/35) blank for dedication rows (no WS/PBS source value). -->
        <td class="'.$cls.'"></td>
        <td class="'.$cls.'"></td>
    </tr>';

?>