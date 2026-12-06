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
 * Plugin upgrade steps.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Execute local_coursemeta upgrade from the given old version.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_coursemeta_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    // Upgrade step to add course-level metadata table.
    if ($oldversion < 2026022402) {
        $table = new xmldb_table('local_coursecore_meta');

        // Adding fields to table local_coursecore_meta.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('identifier', XMLDB_TYPE_CHAR, '36', null, XMLDB_NOTNULL, null, null);
        $table->add_field('title', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('license', XMLDB_TYPE_CHAR, '50', null, null, null, null);
        $table->add_field('keywords', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('creator', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('date_created', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('date_modified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table local_coursecore_meta.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('courseid_fk', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);

        // Adding indexes to table local_coursecore_meta.
        $table->add_index('courseid_idx', XMLDB_INDEX_UNIQUE, ['courseid']);
        $table->add_index('identifier_idx', XMLDB_INDEX_UNIQUE, ['identifier']);

        // Conditionally launch create table for local_coursecore_meta.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026022402, 'local', 'coursemeta');
    }

    if ($oldversion < 2026022507) {
        $table = new xmldb_table('local_coursemeta');
        $field = new xmldb_field('license', XMLDB_TYPE_CHAR, '50', null, null, null, null, 'description');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026022507, 'local', 'coursemeta');
    }

    if ($oldversion < 2026031700) {
        $table = new xmldb_table('local_coursecore_meta');
        $field = new xmldb_field('difficulty_level', XMLDB_TYPE_CHAR, '30', null, null, null, null, 'keywords');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026031700, 'local', 'coursemeta');
    }

    if ($oldversion < 2026040700) {
        $table = new xmldb_table('local_coursecore_meta');
        $field = new xmldb_field('alan', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'difficulty_level');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026040700, 'local', 'coursemeta');
    }

    if ($oldversion < 2026041700) {
        // No schema changes. This savepoint forces Moodle to register the new plugin version
        // and refresh plugin caches/templates after the instructor profile card update.
        upgrade_plugin_savepoint(true, 2026041700, 'local', 'coursemeta');
    }

    if ($oldversion < 2026041701) {
        // No schema changes. Refreshes caches after the robust instructor lookup and
        // browser-side profile enrichment fallback.
        upgrade_plugin_savepoint(true, 2026041701, 'local', 'coursemeta');
    }

    if ($oldversion < 2026120600) {
        // Retire the subject-area mapping while preserving previously entered values.
        $table = new xmldb_table('local_coursecore_meta');
        $field = new xmldb_field('alan', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'difficulty_level');
        if ($dbman->field_exists($table, $field)) {
            $dbman->rename_field($table, $field, 'legacyalan');
        }

        upgrade_plugin_savepoint(true, 2026120600, 'local', 'coursemeta');
    }

    return true;
}
