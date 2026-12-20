<?php
/** Copyright (c) 2026 Marscastle Ltd trading as Forum Fortress; GPL-2.0-or-later. */

namespace forumfortress\protect\migrations;

class v_1_3_8_admin_status extends \phpbb\db\migration\migration
{
    public static function depends_on()
    {
        return ['\\forumfortress\\protect\\migrations\\v_1_3_5_registration_check'];
    }

    public function update_data()
    {
        return [['config_text.add', ['ffprotect_admin_status', '']]];
    }

    public function revert_data()
    {
        return [['config_text.remove', ['ffprotect_admin_status']]];
    }
}
