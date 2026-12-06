<div align="center">
  <img src="https://moodle.org/logo/moodle-logo.svg" alt="Moodle Logo" width="200"/>
  <h1>Moodle Open Courseware Metadata Plugin</h1>
  <p>A powerful, modern Moodle plugin to manage and display Open Educational Resources (OER) metadata and Creative Commons licenses gracefully.</p>

  [![Moodle Version](https://img.shields.io/badge/Moodle-4.5+-orange.svg)](https://moodle.org)
  [![License](https://img.shields.io/badge/License-GPLv3-blue.svg)](https://www.gnu.org/licenses/gpl-3.0.html)
  [![Status](https://img.shields.io/badge/Status-Active-success.svg)]()
</div>

<hr/>

## 🎯 Overview

The **Moodle Open Courseware Metadata** plugin (`local_coursemeta`) empowers educators and institutions to easily assign, manage, and display detailed Open Educational Resources (OER) metadata. 

Whether you're running a massive open online course (MOOC) platform or just sharing specific university materials openly, this plugin brings a sleek, modern, and non-intrusive metadata card directly into your Moodle courses and activity modules.

## ✨ Key Features

*   **🎓 OER First:** Designed specifically for Open Courseware (Açıkders) initiatives.
*   **⚖️ Creative Commons Integration:** Easily apply CC licenses (CC BY, CC BY-SA, CC0, etc.) from a simple UI. License icons and links are automatically rendered.
*   **📚 Course & Resource Level Metadata:** Support for adding metadata to the entire course, OR down to individual activities and resources (PDFs, Videos, Assignments, etc.).
*   **🤖 Auto-populated System Data:** Automatically calculates and displays the file size, MIME type format, creation dates, modification dates, and generates a unique UUID (Identifier) for each resource.
*   **🎨 Smart UI & DOM Injection:** The modern Flexbox-based Mustache template automatically docks into your theme's sidebar (Block Region) or seamlessly sits atop the page content.
*   **🌍 Bilingual Support:** Fully supports English and Turkish out-of-the-box.

## 🚀 Installation

### Method 1: Upload via ZIP (Recommended)
1. Download the latest release from the [Releases](#) tab.
2. Log in to your Moodle site as an Administrator.
3. Go to **Site administration > Plugins > Install plugins**.
4. Upload the ZIP file and select the plugin type `Local plugin (local)`.
5. Follow the on-screen instructions to upgrade the Moodle database.

### Method 2: Git Clone
Clone the repository directly into your Moodle `local` directory:
```bash
cd /path/to/your/moodle/local
git clone https://github.com/yourusername/moodle-local_coursemeta.git coursemeta
```
Then, log in to Moodle as an Admin and trigger the installation process.

## ⚙️ How to Use

### Managing Course Metadata
The sidebar card appears on the course page using course details and site defaults before the first metadata edit.

1. Go to your Moodle Course.
2. Under the **More** dropdown menu (or course administration), click **Course Metadata (Edit)**.
3. Enter your title, description, keywords, and select a default Creative Commons license.
4. Save the form to display your edits in the course sidebar.

The **Modified** date on the course card is the last time the course *content* changed: an activity, resource or section was added, edited or removed, or the course settings were updated. It is read from Moodle's logs and falls back to the course's own timestamps when the log store is disabled or old logs were cleaned up. Saving the metadata form does not change it.

### Managing Resource/Activity Metadata
1. Turn on **Edit mode**.
2. Click the three dots (options menu) next to any Activity or Resource.
3. Select **Edit Metadata (AEK Metadata Düzenle)**.
4. Fill in the specific details for that resource file.
5. Save the form. When viewers open the resource, the metadata badge will display detailed, auto-detected file information.

## 🛠 Configuration (Site Admin)

As an administrator, you can tweak the plugin settings globally:
Navigate to **Site administration > Plugins > Local plugins > Open Courseware Metadata**.
*   **Default License:** Choose which license is pre-selected when educators open the metadata form.
*   **Visibility Toggle:** Globally turn the metadata badge displays on or off across your Moodle installation without uninstalling the plugin.

## 📸 Screenshots

*(Add screenshots here)*
* **Course Sidebar View**
* **Metadata Editor Form**
* **Tooltip UUID Interaction**

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!
Feel free to check out the [issues page](#) to grab an open task.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is part of Moodle and is therefore licensed under the [GNU GPL v3 or later](https://www.gnu.org/licenses/gpl-3.0.html) - see the `LICENSE` file for details.

---
<div align="center">
  <i>Developed by Ilyas Akkus for Open Education.</i>
</div>
