Usage: sakura plugin (local copy)

Files added here:
- jquery-sakura.min.js  (plugin)
- README.md            (this file)

How to reuse in another project:
1. Make sure jQuery is loaded before the plugin:
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
2. Include the sakura CSS (relative path):
   <link rel="stylesheet" href="./css/sakura.css">
3. Include the plugin JS (relative path):
   <script src="./assets/sakura/jquery-sakura.min.js"></script>
4. Add the container to your markup (body-level recommended):
   <div class="sakura-falling"></div>
5. Initialize (example in your JS):
   $('.sakura-falling').sakura();

Notes:
- You can change the target selector and options. See the upstream plugin for available options.
- If you want the petals in a smaller area, add a container with fixed width/height and call .sakura() on it.
- The keyframes/styles are in ./css/sakura.css — copy that file if you only want the CSS.