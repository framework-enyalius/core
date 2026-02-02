<?php
namespace core\controller;

/**
 * An example of a general-purpose implementation that includes the optional
 * functionality of allowing multiple base directories for a single namespace
 * prefix.
 *
 * Given a foo-bar package of classes in the file system at the following
 * paths ...
 *
 *     /path/to/packages/foo-bar/
 *         src/
 *             Baz.php             # Foo\Bar\Baz
 *             Qux/
 *                 Quux.php        # Foo\Bar\Qux\Quux
 *         tests/
 *             BazTest.php         # Foo\Bar\BazTest
 *             Qux/
 *                 QuuxTest.php    # Foo\Bar\Qux\QuuxTest
 *
 * ... add the path to the class files for the \Foo\Bar\ namespace prefix
 * as follows:
 *
 *      <?php
 *      // instantiate the loader
 *      $loader = new \Example\Psr4AutoloaderClass;
 *
 *      // register the autoloader
 *      $loader->register();
 *
 *      // register the base directories for the namespace prefix
 *      $loader->addNamespace('Foo\Bar', '/path/to/packages/foo-bar/src');
 *      $loader->addNamespace('Foo\Bar', '/path/to/packages/foo-bar/tests');
 *
 * The following line would cause the autoloader to attempt to load the
 * \Foo\Bar\Qux\Quux class from /path/to/packages/foo-bar/src/Qux/Quux.php:
 *
 *      <?php
 *      new \Foo\Bar\Qux\Quux;
 *
 * The following line would cause the autoloader to attempt to load the
 * \Foo\Bar\Qux\QuuxTest class from /path/to/packages/foo-bar/tests/Qux/QuuxTest.php:
 *
 *      <?php
 *      new \Foo\Bar\Qux\QuuxTest;
 * 
 * @link http://www.php-fig.org/psr/psr-4/ Fonte PSR-4
 * @version 1.1
 * @author Marcio Bigolin <marcio.bigolinn@gmail.com>
 */
class AutoLoader
{
    /**
     * An associative array where the key is a namespace prefix and the value
     * is an array of base directories for classes in that namespace.
     *
     * @var array
     */
    protected $prefixes = [];
    private $classes = [];
    private $dirs = [];

    private $cacheFile;

    public function __construct()
    {
        // Define cache file path relative to this file
        // core/controller/AutoLoader.class.php -> core/controller -> core -> khonsu -> z_data
        $this->cacheFile = CACHE . '/class_index.php';
        $this->loadCache();
    }

    private function loadCache()
    {
        if (file_exists($this->cacheFile)) {
            $cached = include $this->cacheFile;
            if (is_array($cached)) {
                // Merge cached classes with existing ones (though usually empty at this point)
                $this->classes = array_merge($this->classes, $cached);
            }
        }
    }

    private function updateCache($class, $path)
    {
        // Strip .class.php extension as $this->classes expects base path
        $basePath = str_replace('.class.php', '', $path);

        $this->classes[$class] = $basePath;

        // Save the updated map (including manually added ones is fine/good)
        // Optimization: We could try to read strict content, but rewriting is safer for consistency.
        file_put_contents($this->cacheFile, '<?php return ' . var_export($this->classes, true) . ';');
    }


    /**
     * Register loader with SPL autoloader stack.
     *
     * @return void
     */
    public function register()
    {
        spl_autoload_register(array($this, 'loadClass'));
    }

    /**
     * Adds a base directory for a namespace prefix.
     *
     * @param string $prefix The namespace prefix.
     * @param string $base_dir A base directory for class files in the
     * namespace.
     * @param bool $prepend If true, prepend the base directory to the stack
     * instead of appending it; this causes it to be searched first rather
     * than last.
     * @return void
     */
    public function addNamespace($prefix, $base_dir, $prepend = false)
    {
        // normalize namespace prefix
        $prefix = trim($prefix, '\\') . '\\';

        // normalize the base directory with a trailing separator
        $base_dir = rtrim($base_dir, DIRECTORY_SEPARATOR) . '/';

        // initialize the namespace prefix array
        if (isset($this->prefixes[$prefix]) === false) {
            $this->prefixes[$prefix] = array();
        }

        // retain the base directory for the namespace prefix
        if ($prepend) {
            array_unshift($this->prefixes[$prefix], $base_dir);
        } else {
            array_push($this->prefixes[$prefix], $base_dir);
        }
    }

    public function addClass($class, $path)
    {
        $this->classes[$class] = $path;
        return $this;
    }

    /**
     * Loads the class file for a given class name.
     *
     * @param string $class The fully-qualified class name.
     * @return mixed The mapped file name on success, or boolean false on
     * failure.
     */
    public function loadClass($class)
    {
        // the current namespace prefix
        $prefix = $class;

        // work backwards through the namespace names of the fully-qualified
        // class name to find a mapped file name
        while (false !== $pos = strrpos($prefix, '\\')) {

            // retain the trailing namespace separator in the prefix
            $prefix = substr($class, 0, $pos + 1);

            // the rest is the relative class name
            $relative_class = substr($class, $pos + 1);

            // try to load a mapped file for the prefix and relative class
            $mapped_file = $this->loadMappedFile($prefix, $relative_class);
            if ($mapped_file) {
                return $mapped_file;
            }

            // remove the trailing namespace separator for the next iteration
            // of strrpos()
            $prefix = rtrim($prefix, '\\');
        }
        if (strrpos($prefix, '\\') === false) {
            $this->loaderWithoutNamespace($class);
        }
    }

    public function loaderWithoutNamespace($class)
    {
        if (isset($this->classes[$class])) {
            $file = $this->classes[$class] . '.class.php';
            if (file_exists($file)) {
                require $file;
                return;
            }
            // Fallback if file missing (cache invalidation check technically needed but low risk)
        }

        $foundFile = $this->searchInApp($class, ROOT);
        if ($foundFile) {
            $this->updateCache($class, $foundFile);
        }
    }

    /**
     * Método que procura recursivamente por uma classe em uma pasta.
     *
     * @param string $class
     * @param string $dir
     * @return string|boolean Path to file if found, false otherwise
     */
    private function searchInApp($class, $dir = '')
    {
        // Try direct file check first
        $file = $dir . $class . '.class.php';
        if ($this->requireFile($file)) {
            return $file;
        }
        return $this->readDir($class, $dir);
    }

    private function readDir($class, $dir)
    {
        if ($handle = opendir($dir)) {
            while (false !== ($file = readdir($handle))) {
                if ($file == '.' || $file == '..') {
                    continue;
                }

                $path = $dir . '/' . $file;

                if (is_dir($path)) {
                    $found = $this->searchInApp($class, $path . '/');
                    if ($found) {
                        closedir($handle);
                        return $found;
                    }
                } else if ($file == $class . '.class.php') { // Corrected check
                    // Just check filename match to avoid extra requireFile call if we just need path here, 
                    // but searchInApp does requireFile.
                    // Wait, original code did: if ($file == $class) { requireFile... }
                    // But strict check: file must include extension?
                    // Original line 178: } else if ($file == $class) { 
                    // This seems WRONG in original unless $class includes .class.php?
                    // No, searchInApp line 166: $dir . $class . '.class.php'
                    // recurses with just $class.
                    // In readDir loop, $file is filename.
                    // If $class is "User", $file should be "User.class.php"?
                    // Or maybe original code assumed $file WITHOUT extension?
                    // Ah, line 178 original: $file == $class. 
                    // Then line 179: requireFile($dir . $class . '.class.php').
                    // If $file is "User.class.php", and $class is "User". They are NOT equal.
                    // So the original code line defined at 178 was probably never true for standard files! 
                    // Unless $class passed includes extension?
                    // Let's assume standard behavior: we need to find $class . '.class.php'.
                    // However, to be safe and maintain "search" logic, let's look for $class . '.class.php'.

                    if ($file == $class . '.class.php') {
                        $fullPath = $dir . '/' . $file;
                        require $fullPath;
                        closedir($handle);
                        return $fullPath;
                    }
                }
            }
            closedir($handle);
        }
        return false;
    }

    /**
     * Load the mapped file for a namespace prefix and relative class.
     *
     * @param string $prefix The namespace prefix.
     * @param string $relative_class The relative class name.
     * @return mixed Boolean false if no mapped file can be loaded, or the
     * name of the mapped file that was loaded.
     */
    protected function loadMappedFile($prefix, $relative_class)
    {
        // are there any base directories for this namespace prefix?
        if (isset($this->prefixes[$prefix]) === false) {
            return false;
        }

        // look through base directories for this namespace prefix
        foreach ($this->prefixes[$prefix] as $base_dir) {

            // replace the namespace prefix with the base directory,
            // replace namespace separators with directory separators
            // in the relative class name, append with .php
            $file = $base_dir
                . str_replace('\\', '/', $relative_class)
                . '.class.php';

            // if the mapped file exists, require it
            if ($this->requireFile($file)) {
                // yes, we're done
                return $file;
            }
        }

        // never found it
        return false;
    }

    /**
     * If a file exists, require it from the file system.
     *
     * @param string $file The file to require.
     * @return bool True if the file exists, false if not.
     */
    protected function requireFile($file)
    {
        if (file_exists($file)) {
            require $file;
            return true;
        }
        return false;
    }
}
