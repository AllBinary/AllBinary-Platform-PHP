<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoInterfaceView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $transformInfoInterface = null;
    public static $jci_TransformInfoInterfaceView = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoInterfaceView) {
            return;
        }
        self::$jci_TransformInfoInterfaceView = true;
    }

    public function initFields_TransformInfoInterfaceView() {
        return $this;
    }
    public function jinit_TransformInfoInterfaceView_1($transformInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoInterfaceView();
        $this->transformInfoInterface = $transformInfoInterface;
        return $this;
    }
    public function toXmlNode_1($document) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, $this->transformInfoInterface->toHashMap_0());
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoInterfaceView::jclinit();

