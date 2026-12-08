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
 * Tests for certificate issue date template variables.
 *
 * @package   mod_certificatebeautiful
 * @copyright 2026 Eduardo Kraus https://eduardokraus.com/
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_certificatebeautiful;

use advanced_testcase;
use certificatebeautifuldatainfo_certificateissue\datainfo\certificateissue;
use certificatebeautifuldatainfo_functions\datainfo\functions;
use mod_certificatebeautiful\datainfo\help_base;
use mod_certificatebeautiful\pdf\replace_tags;
use stdClass;

/**
 * Tests for certificate issue date template variables.
 *
 * @covers \certificatebeautifuldatainfo_certificateissue\datainfo\certificateissue
 * @covers \mod_certificatebeautiful\pdf\replace_tags
 */
final class certificate_date_test extends advanced_testcase {
    /**
     * Both date variables must remain available when rendering multiple pages.
     */
    public function test_creation_date_variables(): void {
        $certificate = (object)["description" => "Test certificate"];
        $issue = (object)["code" => "TEST", "timecreated" => 1793092080];
        $expected = userdate($issue->timecreated);

        for ($i = 0; $i < 2; $i++) {
            $data = certificateissue::get_data($certificate, $issue);
            $this->assertSame(1793092080, $data["timecreated_raw"]);
            $this->assertSame($expected, $data["timecreated"]);
            $this->assertSame(1793092080, $issue->timecreated);
        }
    }

    /**
     * Date formats must retain their literal spaces when using the raw timestamp.
     */
    public function test_custom_creation_date_format(): void {
        $certificate = (object)["description" => "Test certificate"];
        $issue = (object)["code" => "TEST", "timecreated" => 1793092080];
        $user = new stdClass();
        $renderer = new replace_tags(new stdClass(), new stdClass(), $user, $certificate, $issue);

        $renderer->set_html('San Salvador, {{userdate({$CERTIFICATE->timecreated_raw},%d de %B de %Y)}}');
        $html = help_base::replace($renderer->out_page()->htmldata, certificateissue::CLASS_NAME,
            certificateissue::get_data($certificate, $issue));
        $html = functions::replace($html, $user);

        $this->assertSame("San Salvador, " . userdate($issue->timecreated, "%d de %B de %Y"), $html);
    }
}
