<?php
// Generated Code Do Not Modify
namespace admin\tags;

class UserTag extends \admin\tags\TableTag {
    public $role = null;
    public $enable = null;
    public static $jci_UserTag = false;

    public static function jclinit() {
        if (self::$jci_UserTag) {
            return;
        }
        self::$jci_UserTag = true;
    }

    public function initFields_UserTag() {
        return $this;
    }
    public function jinit_UserTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_UserTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\UserHelperFactory())->jinit_UserHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\UserHelperFactory())->jinit_UserHelperFactory_0());
        return $this;
    }
    public function setRole_1($value) {
        $this->role = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\user\role\UserRoleData::$NAME, $this->role);
    }
    public function setEnable_1($value) {
        $this->enable = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE, $this->enable);
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                return parent::doStartTag_0();
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN67543) {
            $jcN67543 = \JR::caught($jxN67543);
            if (($jcN67543 instanceof \java\lang\Exception)) {
                $e = $jcN67543;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67543;
            }
        }
    }
}

\admin\tags\UserTag::jclinit();

