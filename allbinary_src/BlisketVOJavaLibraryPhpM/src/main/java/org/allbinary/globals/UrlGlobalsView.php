<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class UrlGlobalsView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public static $jci_UrlGlobalsView = false;

    public static function jclinit() {
        if (self::$jci_UrlGlobalsView) {
            return;
        }
        self::$jci_UrlGlobalsView = true;
    }

    public function initFields_UrlGlobalsView() {
        return $this;
    }
    public function jinit_UrlGlobalsView_0() {
        $this->jinit_Object_0();
        $this->initFields_UrlGlobalsView();
        return $this;
    }
    public function toXmlNode_1($document) {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\globals\UrlGlobalsData::$WEBAPPPATH, \org\allbinary\globals\URLGLOBALS::getWebappPath_0());
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\globals\UrlGlobalsData::$NAME, $hashMap);
        return $node;
    }
}

\org\allbinary\globals\UrlGlobalsView::jclinit();

