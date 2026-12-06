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

namespace mod_avatar\output;

use core\output\named_templatable;
use renderable;
use renderer_base;

/**
 * The primary avatar of a learner as the pilot of the HUD of the level maps of format_levels.
 *
 * Shows the image of the level the learner has reached, the name and the level as pips. A click opens the page of the
 * avatar in a popup, so that the learner does not leave the level map.
 *
 * @package    mod_avatar
 * @copyright  2026 bdecent GmbH <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class levels_hud_pilot implements named_templatable, renderable {
    /** @var bool Whether the HUD shows the stage as a badge on the pilot, so the widget has no dots. */
    protected $badge = false;

    /**
     * Constructor.
     *
     * @param \mod_avatar\avatar $avatar The primary avatar.
     * @param \stdClass $useravatar The record of avatar_user: the level (variant) the learner has reached.
     */
    public function __construct(
        /** @var \mod_avatar\avatar The primary avatar. */
        protected \mod_avatar\avatar $avatar,
        /** @var \stdClass The record of avatar_user. */
        protected \stdClass $useravatar
    ) {
    }

    /**
     * Get the pilot of a learner: the primary avatar.
     *
     * @param int $userid The learner.
     * @return self|null Null without a primary avatar.
     */
    public static function for_user(int $userid): ?self {
        $useravatar = \mod_avatar\collection::get_primary_avatar($userid);
        if (!$useravatar) {
            return null;
        }
        return new self(\mod_avatar\avatar::get_avatar_by_id((int) $useravatar->avatarid), $useravatar);
    }

    /**
     * Get the name of the template.
     *
     * @param renderer_base $renderer
     * @return string
     */
    public function get_template_name(renderer_base $renderer): string {
        return 'mod_avatar/levels_hud_pilot';
    }

    /**
     * Whether the HUD shows the stage of the avatar as a badge on the pilot.
     *
     * @param bool $badge
     * @return void
     */
    public function set_badge(bool $badge): void {
        $this->badge = $badge;
    }

    /**
     * Get the stage of the avatar: the variant the learner reached, of all variants.
     *
     * @return array variant and total.
     */
    public function get_stage(): array {
        return ['variant' => (int) $this->useravatar->variant, 'total' => max(1, (int) $this->avatar->variants)];
    }

    /**
     * Export the pilot: image, name, level, and the page of the avatar for the popup.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $info = new avatar_info($this->avatar, $this->useravatar);
        $details = $info->export_for_template($output);
        $variant = (int) $this->useravatar->variant;
        $total = max(1, (int) $this->avatar->variants);
        $pips = [];
        for ($i = 1; $i <= $total; $i++) {
            $pips[] = ['reached' => $i <= $variant];
        }
        $a = ['name' => $details['name'], 'variant' => $variant, 'total' => $total];
        return [
            'avatarid' => (int) $this->avatar->id,
            'name' => $details['name'],
            'image' => (string) $info->get_thumbnail_image_url(),
            'variant' => $variant,
            'total' => $total,
            'pips' => $total > 1 && !$this->badge ? $pips : [],
            'label' => get_string('levelshudpilot', 'mod_avatar', $a),
            'url' => (new \moodle_url('/mod/avatar/view_avatar.php', ['avatarid' => $this->avatar->id]))->out(false),
            'details' => $output->render_from_template('mod_avatar/avatar_info', $details),
        ];
    }
}
