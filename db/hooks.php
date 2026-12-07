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

/**
 * Avatar hooks.
 *
 * @package    mod_avatar
 * @copyright  2025 bdecent GmbH <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => core_user\hook\extend_user_menu::class, // Extend the user menu and include my avatars.
        'callback' => [\mod_avatar\util::class, 'include_myavatars_usermenu'],
        'priority' => 500,
    ],
    [
        // The primary avatar as the pilot of the HUD of the level maps of format_levels, when it is installed.
        'hook' => \format_levels\hook\hud_widgets::class,
        'callback' => [\mod_avatar\local\levels_hud::class, 'add_pilot'],
    ],
];
