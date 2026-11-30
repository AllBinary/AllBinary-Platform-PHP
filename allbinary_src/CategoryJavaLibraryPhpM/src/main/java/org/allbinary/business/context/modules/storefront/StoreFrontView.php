<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront;

class StoreFrontView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $storeFrontInterface = null;
    public static $jci_StoreFrontView = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontView) {
            return;
        }
        self::$jci_StoreFrontView = true;
    }

    public function initFields_StoreFrontView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontView_1($storeFrontInterface) {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3(('Constructing: StoreFrontView for: ' . \JR::s($storeFrontInterface->getName_0())), $this, $commonStrings->GET_INSTANCE);
        }
        $this->storeFrontInterface = $storeFrontInterface;
        return $this;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->storeFrontInterface->toHashMap_0();
        $storeFrontData = \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0();
        $hashMap->put_2($storeFrontData->CURRENTHOMEHOSTNAME, $this->storeFrontInterface->getCurrentHomeHostName_0());
        $hashMap->put_2($storeFrontData->CURRENTHOMEHOSTNAMEPATH, $this->storeFrontInterface->getCurrentHomeHostNamePath_0());
        $hashMap->put_2($storeFrontData->CURRENTHOSTNAME, $this->storeFrontInterface->getCurrentHostName_0());
        $hashMap->put_2($storeFrontData->CURRENTHOSTNAMEPATH, $this->storeFrontInterface->getCurrentHostNamePath_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\basket\BasketData::$NAME, $this->storeFrontInterface->getBasketName_0());
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $storeFrontData->NAME, $hashMap);
        return $node;
    }
}

\org\allbinary\business\context\modules\storefront\StoreFrontView::jclinit();

