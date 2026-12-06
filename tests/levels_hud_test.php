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

namespace mod_avatar;

use mod_avatar\output\levels_hud_pilot;

/**
 * Tests of the primary avatar as the pilot of the HUD of the level maps of format_levels.
 *
 * @package    mod_avatar
 * @copyright  2026 bdecent GmbH <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_avatar\output\levels_hud_pilot
 * @covers     \mod_avatar\local\levels_hud
 */
final class levels_hud_test extends \advanced_testcase {
    /**
     * Learners without a primary avatar have no pilot; with one, the HUD shows its level.
     */
    public function test_pilot(): void {
        global $PAGE;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_avatar');
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $this->assertNull(levels_hud_pilot::for_user($user->id));

        $avatar = $generator->create_avatar(['name' => 'Nova', 'variants' => 3]);
        $generator->create_user_avatar(['userid' => $user->id, 'avatarid' => $avatar->id, 'variant' => 2]);

        $data = levels_hud_pilot::for_user($user->id)->export_for_template($PAGE->get_renderer('core'));
        $this->assertSame('Nova', $data['name']);
        $this->assertSame(2, $data['variant']);
        $this->assertSame(3, $data['total']);
        $this->assertSame([true, true, false], array_column($data['pips'], 'reached'));
        $this->assertStringContainsString('avatarimage2', $data['image']);
        $this->assertStringContainsString('view_avatar.php?avatarid=' . $avatar->id, $data['url']);
        $this->assertStringContainsString('Nova', $data['details']);
        $label = get_string('levelshudpilot', 'mod_avatar', ['name' => 'Nova', 'variant' => 2, 'total' => 3]);
        $this->assertSame($label, $data['label']);
    }

    /**
     * The hook callback replaces the pilot of the HUD with the primary avatar, when format_levels is installed.
     */
    public function test_hook_callback(): void {
        if (!class_exists(\format_levels\hook\hud_widgets::class)) {
            $this->markTestSkipped('format_levels with the HUD is not installed.');
        }
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course(['format' => 'levels', 'numsections' => 1]);
        $user = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($user);
        $section = get_fast_modinfo($course)->get_section_info(1);

        $hook = new \format_levels\hook\hud_widgets($course, $section, $user);
        local\levels_hud::add_pilot($hook);
        $this->assertNull($hook->get_pilot());

        $generator = $this->getDataGenerator()->get_plugin_generator('mod_avatar');
        $avatar = $generator->create_avatar(['name' => 'Nova']);
        $generator->create_user_avatar(['userid' => $user->id, 'avatarid' => $avatar->id]);
        $hook = new \format_levels\hook\hud_widgets($course, $section, $user);
        local\levels_hud::add_pilot($hook);
        $this->assertSame('mod_avatar_pilot', $hook->get_pilot()['name']);
        $this->assertInstanceOf(levels_hud_pilot::class, $hook->get_pilot()['widget']);

        // Where the format draws a badge on the pilot, the stage is the badge and the widget has no dots.
        if (method_exists($hook, 'get_pilot_badge') && $hook->get_pilot_badge()) {
            global $PAGE;
            $this->assertSame('mod_avatar_stage', $hook->get_pilot_badge()['name']);
            $this->assertMatchesRegularExpression('~^\\d+/\\d+$~', $hook->get_pilot_badge()['text']);
            $data = $hook->get_pilot()['widget']->export_for_template($PAGE->get_renderer('core'));
            $this->assertSame([], $data['pips']);
        }
    }
}
