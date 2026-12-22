<?php

namespace App\Core\Hooks;

class HookManager
{
    protected static $actions = [];
    protected static $filters = [];

    /**
     * ----------------------------------------------------
     * addAction()
     * ----------------------------------------------------
     * Registers a callback function to a specific action hook.
     *
     * - $hook = hook name (string)
     * - $callback = function to execute when hook is triggered
     * - $priority = lower number runs earlier
     *
     * This is equivalent to WordPress: add_action('hook', 'callback')
     */
    public static function addAction($hook, $callback, $priority = 10)
    {
        if (!isset(self::$actions[$hook])) {
            self::$actions[$hook] = [];
        }

        if (!isset(self::$actions[$hook][$priority])) {
            self::$actions[$hook][$priority] = [];
        }

        self::$actions[$hook][$priority][] = $callback;
    }

    /**
     * ----------------------------------------------------
     * doAction()
     * ----------------------------------------------------
     * Executes all callbacks attached to the given action hook.
     *
     * Example:
     * HookManager::doAction('init');
     *
     * - Sorts callbacks by priority
     * - Calls each callback with provided arguments
     *
     * This is equivalent to WordPress: do_action('hook')
     */
    public static function doAction($hook, ...$args)
    {
        if (!isset(self::$actions[$hook])) {
            return;
        }

        ksort(self::$actions[$hook]);

        foreach (self::$actions[$hook] as $priority => $callbacks) {
            foreach ($callbacks as $callback) {
                call_user_func_array($callback, $args);
            }
        }
    }

    /**
     * ----------------------------------------------------
     * addFilter()
     * ----------------------------------------------------
     * Registers a callback that modifies and returns a value.
     *
     * - Filters must always return something.
     * - Similar to WordPress add_filter('hook', 'callback')
     */
    public static function addFilter($hook, $callback, $priority = 10)
    {
        if (!isset(self::$filters[$hook])) {
            self::$filters[$hook] = [];
        }

        if (!isset(self::$filters[$hook][$priority])) {
            self::$filters[$hook][$priority] = [];
        }

        self::$filters[$hook][$priority][] = $callback;
    }


    /*
    |--------------------------------------------------------------------------
    | Apply Filters Hook
    |--------------------------------------------------------------------------
    |
    | Purpose:
    |   Diyeko hook name ko sabai registered filter callbacks haru
    |   priority anusar execute garera value modify garne.
    |
    | Flow:
    |   1. Hook ko lagi filter register bhayako cha ki chaina check garxa
    |   2. Filters haru priority anusar sort garxa (low to high)
    |   3. Sabai callbacks sequentially call garxa
    |   4. harek callback ko output next callback ko input huncha
    |   5. Final modified value return garxa
    |
    | Parameters:
    |   - string $hook  : Hook / filter name
    |   - mixed  $value : Initial value (filter huney data)
    |   - mixed  ...$args : Callback haru ma pass hune extra arguments
    |
    | Returns:
    |   - mixed : Filters apply bhayeko final value
    |
    */
    public static function applyFilters($hook, $value, ...$args)
    {
        // Yo hook ko naam ($hook) ko lagi kunai pani filter / plugin
        // register bhako xa ki xaina check garxa
        if (!isset(self::$filters[$hook])) { //
            return $value;  // Kunai filter register bhako xaina bhane ,j value aako xa(default/previous outpu),tehi value execution stop garxa
        }
        // sano priority pahila, thulo priority pachi
        ksort(self::$filters[$hook]); // priority system (5 first,10 default,20 last)

        // Yo hook ko sabai priority level ma register bhayeka callbacks(plugins) haru loop garxa
        foreach (self::$filters[$hook] as $priority => $callbacks) {

            // yautai priority ma multiple callbacks huna sakxa tesaile tyo sabai callback 1/1 garera execute garxa
            foreach ($callbacks as $callback) {
                $value = call_user_func_array( // call_user_func_array le callback function call garxa
                    $callback,
                    array_merge(
                        [$value], //previous filter ko output
                        $args // extra data (e.g. lesson, course, etc.)
                    )
                );
            }
        }

        // Sabai plugins / filters apply bhayepachi
        // final modified value return garincha
        return $value;
    }
}
