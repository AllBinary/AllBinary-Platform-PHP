<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\filter;

class BasicFileFilterUtil extends \java\lang\Object_ {
    public static $jci_BasicFileFilterUtil = false;

    public static function jclinit() {
        if (self::$jci_BasicFileFilterUtil) {
            return;
        }
        self::$jci_BasicFileFilterUtil = true;
    }

    public function initFields_BasicFileFilterUtil() {
        return $this;
    }
    public function jinit_BasicFileFilterUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicFileFilterUtil();
        return $this;
    }
    public static function getInstance_1($extension) {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->add_1($extension);
        $includeFileExtensionsBooleanFileVisitor = (new \org\allbinary\logic\io\file\visitor\IncludeFileExtensionsBooleanFileVisitor())->jinit_IncludeFileExtensionsBooleanFileVisitor_1($vector);
        return (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1($includeFileExtensionsBooleanFileVisitor);
    }
}

\org\allbinary\logic\io\file\filter\BasicFileFilterUtil::jclinit();

