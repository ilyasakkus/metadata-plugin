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
 * Turkish language strings for local_coursemeta.
 *
 * @package     local_coursemeta
 * @copyright   2026 Açıkders Portal
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Açıkders Metadata';
$string['coursemeta'] = 'AEK Metadata';
$string['editmetadata'] = 'AEK Metadata Düzenle';
$string['viewmetadata'] = 'AEK Metadata Görüntüle';
$string['coursemeta_overview'] = 'AEK Metadata Özeti';

// Form başlıkları.
$string['resource_info_header'] = 'Kaynak Bilgileri';

// Form alanları (manuel).
$string['meta_title'] = 'Başlık';
$string['meta_title_help'] = 'Bu kaynak için kısa ve açıklayıcı bir başlık girin.';
$string['meta_description'] = 'Açıklama';
$string['meta_description_help'] = 'Bu kaynağın kısa açıklaması (en fazla 200 karakter).';
$string['license'] = 'Lisans';
$string['license_help'] = 'Bu kaynak için açık lisansı seçin. CC BY-SA 4.0 önerilmektedir.';
$string['keywords'] = 'Anahtar Kelimeler';
$string['keywords_help'] = 'Bu kaynağı tanımlayan 5-10 adet virgülle ayrılmış anahtar kelime girin.';
$string['learning_resource_type'] = 'Kaynak Türü';
$string['learning_resource_type_help'] = 'Öğrenme kaynağının türünü seçin.';
$string['alan'] = 'Alan';
$string['alan_help'] = '"Müfredat Dışı" kategorisinin altındaki alanlardan birini seçin.';
$string['alan_select'] = '-- Alan seçin --';
$string['alan_invalid'] = 'Lütfen listeden geçerli bir alan seçin.';
$string['difficulty_level'] = 'Zorluk Seviyesi';
$string['difficulty_level_beginner'] = 'Başlangıç';
$string['difficulty_level_intermediate'] = 'Orta Seviye';
$string['difficulty_level_advanced'] = 'İleri Seviye';

// Lisans adları.
$string['license_none'] = '-- Lisans seçin --';
$string['license_cc_by_4'] = 'Creative Commons Atıf 4.0 (CC BY)';
$string['license_cc_by_sa_4'] = 'Creative Commons Atıf-AynıLisanslaPaylaş 4.0 (CC BY-SA)';
$string['license_cc_by_nc_4'] = 'Creative Commons Atıf-Gayriticari 4.0 (CC BY-NC)';
$string['license_cc_by_nc_sa_4'] = 'Creative Commons Atıf-Gayriticari-AynıLisanslaPaylaş 4.0 (CC BY-NC-SA)';
$string['license_cc_by_nd_4'] = 'Creative Commons Atıf-Türetilemez 4.0 (CC BY-ND)';
$string['license_cc_by_nc_nd_4'] = 'Creative Commons Atıf-Gayriticari-Türetilemez 4.0 (CC BY-NC-ND)';
$string['license_cc0_1'] = 'CC0 1.0 Evrensel (Kamu Malı)';
$string['license_gfdl'] = 'GNU Özgür Belgeleme Lisansı (GFDL)';
$string['license_mit'] = 'MIT Lisansı';

// Kaynak türleri.
$string['resource_type_none'] = '-- Tür seçin --';
$string['resource_type_pdf'] = 'PDF Doküman';
$string['resource_type_video'] = 'Video';
$string['resource_type_presentation'] = 'Sunum';
$string['resource_type_quiz'] = 'Sınav / Quiz';
$string['resource_type_assignment'] = 'Ödev';
$string['resource_type_interactive'] = 'Etkileşimli İçerik';
$string['resource_type_audio'] = 'Ses Kaydı';
$string['resource_type_image'] = 'Görsel';
$string['resource_type_webpage'] = 'Web Sayfası';
$string['resource_type_other'] = 'Diğer';

// Mesajlar.
$string['metadatasaved'] = 'Kaynak metadata bilgileri başarıyla kaydedildi.';
$string['nopermission'] = 'Kaynak metadata bilgilerini yönetme yetkiniz bulunmuyor.';
$string['nometadata'] = 'Bu kaynak için henüz metadata tanımlanmamış.';
$string['description_too_long'] = 'Açıklama en fazla 200 karakter olmalıdır.';
$string['auto_fields_info'] = 'Aşağıdaki alanlar sistem tarafından otomatik doldurulur: Tanımlayıcı (UUID), Oluşturucu, Kurs Kategorisi, Oluşturma Tarihi, Değiştirilme Tarihi, Format (MIME tipi), Dosya Boyutu ve URL.';

// Badge / gösterim etiketleri.
$string['oer_info_title'] = 'Açık Eğitim Kaynağı';
$string['licensedunder'] = 'Lisans';
$string['contentcreator'] = 'Eğitmen';
$string['contentformat'] = 'Format';
$string['contentfilesize'] = 'Dosya Boyutu';
$string['contentkeywords'] = 'Anahtar Kelimeler';
$string['contentresourcetype'] = 'Kaynak Türü';
$string['coursecategory'] = 'Kurs Kategorisi';
$string['contentdatecreated'] = 'Oluşturulma';
$string['contentdatemodified'] = 'Düzenlenme';
$string['contentidentifier'] = 'Lisans';

// Otomatik alanlar bilgi paneli.
$string['auto_panel_title'] = 'Sistem Bilgileri (otomatik)';

// Özet sayfa.
$string['overview_no_metadata'] = 'Bu kurstaki hiçbir kaynak için henüz metadata tanımlanmamış.';
$string['overview_instructions'] = 'Metadata eklemek için herhangi bir kaynağa veya etkinliğe gidin, ardından ayarlar menüsünden "AEK Metadata Düzenle" seçeneğine tıklayın.';
$string['overview_total_resources'] = 'Metadata Tanımlı Kaynaklar';
$string['overview_licensed_resources'] = 'Lisanslı Kaynaklar';
$string['overview_col_resource'] = 'Kaynak';
$string['overview_missing_metadata'] = 'Metadata Tanımlanmamış Kaynaklar';
$string['overview_add_metadata'] = 'Metadata Ekle';
$string['overview_deleted_resource'] = 'Silinmiş Kaynak';

// Ayarlar.
$string['settings_default_license'] = 'Varsayılan lisans';
$string['settings_default_license_desc'] = 'Kaynak metadata düzenlenirken varsayılan olarak seçili olacak lisans.';
$string['settings_show_in_course'] = 'Kaynak sayfalarında metadata göster';
$string['settings_show_in_course_desc'] = 'Etkinleştirildiğinde, metadata ve lisans bilgileri kaynak sayfalarında gösterilir.';

// Kurs seviyesi metadata.
$string['editcoursemetadata'] = 'Kurs Metadatasını Düzenle';
$string['course_info_header'] = 'Kurs Metadata Bilgileri';
$string['course_auto_fields_info'] = 'Aşağıdaki alanlar otomatik olarak doldurulur: Tanımlayıcı (UUID), Oluşturucu, Kurs Kategorisi, Oluşturma Tarihi ve Değiştirilme Tarihi.';
$string['coursemetadatasaved'] = 'Kurs metadata bilgileri başarıyla kaydedildi.';
$string['coursemeta_course_title'] = 'Kurs Metadatası';
