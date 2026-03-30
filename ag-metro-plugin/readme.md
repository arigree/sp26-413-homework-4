## Assignment 4: Custom WordPress Plugin

### Plugins vs. Theme Functions

Plugins are used to add functionality to a WordPress site that should remain independent of the theme. If features like reading time, shortcodes, or content filters were placed in functions.php, they would be lost if the theme is changed or updated. By placing these features in a plugin, they continue to work no matter which theme is active. This makes plugins the correct place for site-wide functionality that is not tied to visual design.

### Actions vs. Filters

Actions and filters are both part of WordPress’s hook system, but they serve different purposes. Actions allow you to add new functionality at specific points in the page lifecycle, such as adding content to the footer. Filters, on the other hand, allow you to modify existing data before it is displayed. In my plugin, I used an action hook to add a custom message to the footer and a filter hook to modify post content by adding a reading time indicator. This demonstrates how actions add content while filters change content.

### Shortcodes

Shortcodes allow editors to insert dynamic content into posts or pages using a simple tag. In my plugin, I created a pull quote shortcode that displays a styled quote inside an article. The shortcode accepts an attribute for the author name, which has a default value if none is provided. Editors can use it by typing the shortcode directly into the content editor, and it will render as a formatted quote on the front end. This makes it easy to add consistent design elements without needing to write HTML.

### Real-World Reflection

Each feature in my plugin improves the Metro Report for both editors and readers. The reading time indicator helps readers quickly understand how long an article will take to read, which is especially useful for news content. The footer action adds consistent site information without needing to edit theme files. The shortcode allows editors to highlight important quotes in a clean and reusable way, improving article readability and emphasis. Together, these features make the site more user-friendly while keeping the workflow simple for editors.
