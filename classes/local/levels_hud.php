<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace mod_avatar\local;

/**
 * The primary avatar of a learner on the HUD of the level maps of format_levels.
 *
 * @package    mod_avatar
 * @copyright  2026 bdecent GmbH <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class levels_hud {
    /**
     * Show the primary avatar of the learner as the pilot of the HUD, instead of the picture of the user.
     *
     * Learners without a primary avatar keep the pilot of the HUD. Where the format draws a badge on the pilot, the stage
     * of the avatar is the badge, such as 1/3, instead of dots under its name.
     *
     * @param \format_levels\hook\hud_widgets $hook
     * @return void
     */
    public static function add_pilot(\format_levels\hook\hud_widgets $hook): void {
        $pilot = \mod_avatar\output\levels_hud_pilot::for_user((int) $hook->user->id);
        if (!$pilot) {
            return;
        }
        $stage = $pilot->get_stage();
        if ($stage['total'] > 1 && method_exists($hook, 'set_pilot_badge')) {
            $hook->set_pilot_badge(
                'mod_avatar_stage',
                $stage['variant'] . '/' . $stage['total'],
                get_string('levelshudstage', 'mod_avatar', $stage)
            );
            $pilot->set_badge(true);
        }
        $hook->set_pilot('mod_avatar_pilot', $pilot);
    }
}
