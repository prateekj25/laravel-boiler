<?php

namespace Modules\Core\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AdminSidebar extends Component
{
    public $menus;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->menus = \Modules\Menu\Models\Menu::whereNull('parent_id')
            ->with([
                'children' => function ($query) {
                    $query->where('is_active', true)->orderBy('order');
                }
            ])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
    }

    /**
     * Get the view/contents that represent the component.
     */
    public function render(): View|string
    {
        return view('core::components.adminsidebar');
    }
}
