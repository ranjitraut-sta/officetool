# composer.json को autoload.psr-4 मा यो थप्नुहोस्:

"providers": [
"Amd\\DateConversion\\LaravelAMDDateServiceProvider"
]

# यदि helper function चाहिन्छ भने autoload.files मा यो पनि थप्नुहोस्:
"src/Helper/helper.php"

# app.php मा providers array मा यो थप्नुहोस्:

Amd\DateConversion\LaravelAMDDateServiceProvider::class,
