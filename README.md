# 🏗️ Laravel Modular Base Architecture Project

**Default Credentials:**

- Username: `superadmin`
- Password: `123456`

---

## 🛠️ Module Development Guide

# Create empty module structure

````bash
php artisan module:make ModuleName

# Create module with sample CRUD
php artisan module:make ModuleName --with-crud=EntityName


#### 2. Individual Component Creation

```bash
# Create migration
php artisan module:make-migration ModuleName CreateEntityTable

# Create model
php artisan module:make-model ModuleName EntityName

# Create controller
php artisan module:make-controller ModuleName EntityNameController

# Create service
php artisan module:make-service ModuleName EntityNameService

# Create repository
php artisan module:make-repository ModuleName EntityNameRepository
````

#### 3. Complete CRUD Generation

```bash
# Generate full CRUD for existing module
php artisan module:make-crud ModuleName EntityName
```

### 🎨 Module Assets Management

#### Publishing Module Assets

```bash
# Publish specific module assets
php artisan vendor:publish --tag=modulename-assets

# Force republish (overwrite existing)
php artisan vendor:publish --tag=modulename-assets --force

# Publish all module assets
php artisan vendor:publish --provider="App\Modules\ModuleName\Providers\ModuleNameServiceProvider"
```

## 🛠️ Core Utilities

### 🧩 Slug Generation Service

**Location:** `App\Core\Utils\SlugGeneratorService`

**Purpose:** Automatically generates unique, URL-friendly slugs for any model.

## **Uses:**

SlugGeneratorService::generateSlug(
TableName, // table name
$data['name'], // field name
'slug' // unique garne column name
);

**Parameters:**
| Parameter | Description |
|-----------|-------------|
| `TableName::class` | Table Name of that model |
| `$data['name']` | Source field to generate slug from |
| `'slug'` | Database column to store the slug |

## **📁Media Library Integration Guide**##

Yo guide le App\Modules\MediaLibrary use garera frontend dekhi backend samma media kasari handle garne vanera sikaunchha.

1. View Implementation (Blade Components)
   Form ma single ra multiple image ko lagi tala ko components use garnu hola:

{{-- 1. Single Image (Thumbnail, Profile etc.) --}}
<x-form.file-upload
:id="'thumbnail_image'"
:label="'Thumbnail Image'"
:name="'thumbnail_image_media_id'"
:value="isset($data['record']) ? $data['record']->getMediaUrl('thumbnail_image') : null"
/>

{{-- 2. Multiple Images (Gallery) --}}
<x-form.file-upload-multiple
:id="'gallery_images'"
:label="'Gallery Images'"
:name="'images'"
:values="$data['record']->getGalleryMedia('images') ?? []"
:max="10"
/>

2.  Validation & DTO Layer
    Request class ya DTO ma validation rules set garda hamesha \_media_id suffix use garnu:
    // Form Request Rules
    public function rules(): array {
    return [
    // Single Media Fields
    'thumbnail_image_media_id' => 'nullable|exists:media_library,id',
    'thumbnail_image_delete' => 'nullable|exists:media_library,id',

            // Gallery/Multiple Media
            'images'                   => 'nullable|array',
            'images.*'                 => 'nullable|string', // Media IDs
        ];

    }

3.  Service Layer (Backend Logic)
    Controller ya Service ma data save garnu bhanda agadi media handler call garnu:

    // namespace
    use App\Modules\MediaLibrary\Handlers\MediaFieldHandler;
    use App\Modules\MediaLibrary\Handlers\MultipleMediaFieldHandler;

// Case: Handling Single and Multiple Media simultaneously
public function store(array $data) {
    // Process Single Media (can pass array for multiple single fields)
    $data = MediaFieldHandler::handle($data, ['thumbnail_image', 'pdf_file']);

    // Process Multiple Media (Gallery)
    $data = MultipleMediaFieldHandler::handle($data, 'images');

    return $this->model->create($data);

}

---

### 🚀 Quick Summary Table

| Task               | Component/Handler               | Key Param/Suffix          |
| :----------------- | :------------------------------ | :------------------------ |
| **Upload Single**  | `<x-form.file-upload>`          | `_media_id`               |
| **Upload Gallery** | `<x-form.file-upload-multiple>` | `images[]`                |
| **Save Backend**   | `MediaFieldHandler::handle()`   | Field Name (String/Array) |
| **Fetch Image**    | `$record->getMediaUrl()`        | Field Name                |

---

### 🌍 Language Switching

**Location:** `App\Core\Http\Controllers\LanguageController`

**Purpose:** User ko session ma language preference set garxa.

```php
// Route definition
Route::get('/switch-language/{lang}', [LanguageController::class, 'switchLanguage'])
    ->name('switch.language');
```

**Usage in Blade:**

```blade
{{-- Language switcher --}}
<a href="{{ route('switch.language', 'en') }}" class="lang-btn">English</a>
<a href="{{ route('switch.language', 'np') }}" class="lang-btn">नेपाली</a>

{{-- Get current language --}}
{{ app()->getLocale() }}
```

**Supported Languages:**

- `en` - English (default)
- `np` - Nepali

---

**Notification Queue:**
**uses**
-- env. ma QUEUE_CONNECTION lai syns c ko thau ma db garne

<!-- Table Banaune queue ko lagi command-->

php artisan queue:table
php artisan migrate

<!-- Queue Notification run garne command -->

php artisan queue:work --queue=notifications

**\*queue ma data pathaune aba \*\***

<!-- yo chai jaha data saved vako xa teha bata call garne command -->

--- notification lai data saved vaisakepaxi called garne jaile
try {
$this->notifyUsersAsync($enquiry);
} catch (\Exception $e) {
}

---

<!-- private function throw called -->

private function notifyUsersAsync($assessment)
{
$moduleName = ModuleEnum::ENQUIRY->value;
$eventKey = EventEnum::ENQUIRY_SUBMIT->value;

    event(new NotificationEvent(
        new GenericNotification(
            recipients: [(object)['email' => $assessment->email]],
            attributes: $assessment,
            eventKey: $eventKey,
            moduleName: $moduleName,
        )
    ));

}

---

<!-- modules and plugins ko matra migrate garne tarika -->

php artisan migrate --path=app/Modules/PluginManagement/Database/Migrations
php artisan migrate --path=app/Plugins/FillInTheBlank/Database/Migrations

# Bs to Ad and Ad To Bs Converter Package

--- composer require anuzpandey/laravel-nepali-date

**🚀 Happy Coding!**
