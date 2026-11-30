<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\osgi;

class DesktopBundle extends \java\lang\Object_ {
    public $bundle = null;
    public static $jci_DesktopBundle = false;
    public static $DESKTOP_SYMBOLIC_NAME = 'org.knopflerfish.bundle.desktop';

    public static function jclinit() {
        if (self::$jci_DesktopBundle) {
            return;
        }
        self::$jci_DesktopBundle = true;
    }

    public function initFields_DesktopBundle() {
        return $this;
    }
    public function jinit_DesktopBundle_0() {
        $this->jinit_Object_0();
        $this->initFields_DesktopBundle();
        $bundleContext = \bundle\input\automation\InputAutomationBundleActivator::getBundleContext_0();
        if (($bundleContext !== null)) {
            $bundleArray = $bundleContext->getBundles_0();
            $index = 0;
            for (; ($index < \count($bundleArray)); $index = \JR::i32($index + 1)) {
                $bundle = $bundleArray[$index];
                $symbolicName = $bundle->getSymbolicName_0();
                if ((\JS::compareTo_1($symbolicName, self::$DESKTOP_SYMBOLIC_NAME) == 0)) {
                    $this->bundle = $bundle;
                }
            }
        } else {
            $textJDialog = (new \org\allbinary\gui\dialog\BasicTextJDialog())->jinit_BasicTextJDialog_1('BundlContext is Null');
            $textJDialog->setVisible_1(true);
        }
        return $this;
    }
    public function start_0() {
        $this->bundle->start_0();
    }
}

\org\allbinary\input\automation\osgi\DesktopBundle::jclinit();

