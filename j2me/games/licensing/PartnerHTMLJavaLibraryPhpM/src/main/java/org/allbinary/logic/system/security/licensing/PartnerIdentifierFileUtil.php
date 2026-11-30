<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class PartnerIdentifierFileUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $FILE_NAME = null;
    public static $jci_PartnerIdentifierFileUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PartnerIdentifierFileUtil) {
            return;
        }
        self::$jci_PartnerIdentifierFileUtil = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\PartnerIdentifierFileUtil())->jinit_PartnerIdentifierFileUtil_0();
    }

    public function initFields_PartnerIdentifierFileUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->FILE_NAME = 'partner.txt';
        return $this;
    }

    public function jinit_PartnerIdentifierFileUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PartnerIdentifierFileUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function get_0() {
        try {
            $resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
            $partnerString = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            return $partnerString;
        } catch (\Throwable $jxN68546) {
            $jcN68546 = \JR::caught($jxN68546);
            if (($jcN68546 instanceof \java\lang\Exception)) {
                $e = $jcN68546;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET, $e);
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING;
            } else {
                throw $jxN68546;
            }
        }
    }
}

\org\allbinary\logic\system\security\licensing\PartnerIdentifierFileUtil::jclinit();

