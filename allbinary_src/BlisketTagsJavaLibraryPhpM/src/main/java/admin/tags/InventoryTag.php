<?php
// Generated Code Do Not Modify
namespace admin\tags;

class InventoryTag extends \admin\tags\TableTag {
    public $storeName = null;
    public static $jci_InventoryTag = false;

    public static function jclinit() {
        if (self::$jci_InventoryTag) {
            return;
        }
        self::$jci_InventoryTag = true;
    }

    public function initFields_InventoryTag() {
        return $this;
    }
    public function jinit_InventoryTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_InventoryTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\InventoryHelperFactory())->jinit_InventoryHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\InventoryRequestHelperFactory())->jinit_InventoryRequestHelperFactory_0());
        return $this;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    if (((((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$BACKUP) != 0) && (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$RESTORE) != 0)) && (\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->CREATE) != 0)) && (\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DROP) != 0))) {
                        $parentTag = $this->getParent_0();
                        \admin\tags\ParentInventoryTagHelper::getInstance_0()->isValid_2($this, $parentTag);
                        $this->getPropertiesHashMap_0()->put_2(\admin\tags\AbTagData::$PARENT, $parentTag);
                        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
                    }
                    return parent::doStartTag_0();
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN68683) {
            $jcN68683 = \JR::caught($jxN68683);
            if (($jcN68683 instanceof \java\lang\Exception)) {
                $e = $jcN68683;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN68683;
            }
        }
    }
}

\admin\tags\InventoryTag::jclinit();

