# image-editor-ai

Image Editor AI (https://imageeditor-ai.com/) is an online AI image editor: upload a JPEG, PNG, or WebP image and describe the change in plain language, such as removing an object, replacing a background, or adjusting colors and light.

This package is a small offline PHP helper for writing those edit requests. It checks the upload type and size, keeps the details you want preserved, and formats the prompt. It makes no network calls.

## Usage

```php
require 'vendor/autoload.php';

use ImageEditorAi\EditRequest;

$edit = new EditRequest(
    'Replace the background with a pale green wall behind the vase.',
    'the shape of the vase and its shadow',
    '1:1'
);

var_dump(EditRequest::checkUpload('image/png', 1200000)); // true
echo $edit->toPrompt();
```

Homepage: https://imageeditor-ai.com/
