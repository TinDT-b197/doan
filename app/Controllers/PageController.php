<?php
/**
 * Page Controller
 * Static pages
 */

class PageController extends Controller
{
    /**
     * About Us page
     */
    public function about()
    {
        $this->view('page/about');
    }

    /**
     * Warranty Policy
     */
    public function warranty()
    {
        $this->view('page/warranty');
    }

    /**
     * Privacy Policy
     */
    public function privacy()
    {
        $this->view('page/privacy');
    }

    /**
     * Shipping Policy
     */
    public function shipping()
    {
        $this->view('page/shipping');
    }

    /**
     * Contact page
     */
    public function contact()
    {
        $this->view('page/contact');
    }
}
