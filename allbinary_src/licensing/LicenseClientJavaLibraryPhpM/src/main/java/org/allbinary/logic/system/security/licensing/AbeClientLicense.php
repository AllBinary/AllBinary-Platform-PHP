<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class AbeClientLicense extends \java\lang\Object_ implements \org\allbinary\logic\system\security\licensing\AbeLicenseInterface {
    public $hashtable = null;
    public $id = null;
    public $servers = null;
    public $special = null;
    public $licenseType = null;
    public static $jci_AbeClientLicense = false;

    public static function jclinit() {
        if (self::$jci_AbeClientLicense) {
            return;
        }
        self::$jci_AbeClientLicense = true;
    }

    public function initFields_AbeClientLicense() {
        return $this;
    }
    public function jinit_AbeClientLicense_1($hashtable) {
        $this->jinit_Object_0();
        $this->initFields_AbeClientLicense();
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $abeClientInformationData = \org\allbinary\logic\system\security\licensing\AbeClientInformationData::getInstance_0();
        $keyValue = $hashtable->get_1($abeClientInformationData->KEY);
        if (($keyValue !== null)) {
            if (\JR::instanceOf($keyValue, 'String')) {
                $this->hashtable->put_2($abeClientInformationData->KEY, $keyValue);
            }
        }
        $this->id = $hashtable->get_1($abeClientInformationData->LICENSEID);
        $vector = $hashtable->get_1($abeClientInformationData->LICENSESERVERS);
        $this->servers = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->servers->add_1($vector->get_1($index));
        }
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->setSpecial_1($stringUtil->getNonNull_1($hashtable->get_1($abeClientInformationData->SPECIAL)));
        $licenseTypeString = $stringUtil->getNonNull_1($hashtable->get_1($abeClientInformationData->LICENSE_TYPE));
        $this->licenseType = \org\allbinary\logic\system\security\licensing\LicenseTypeFactory::getInstance_0()->getInstance_1($licenseTypeString);
        return $this;
    }
    public static function hasRequiredKeys_1($resultHashtable) {
        $abeClientInformationData = \org\allbinary\logic\system\security\licensing\AbeClientInformationData::getInstance_0();
        if (((($resultHashtable->containsKey_1($abeClientInformationData->LICENSEID) && $resultHashtable->containsKey_1($abeClientInformationData->LICENSESERVERS)) && $resultHashtable->containsKey_1($abeClientInformationData->KEY)) && $resultHashtable->containsKey_1($abeClientInformationData->LICENSE_TYPE))) {
            return true;
        } else {
            return false;
        }
    }
    public function hasKey_0() {
        return $this->isValid_0();
    }
    public function getKey_1($keyName) {
        return $this->hashtable->get_1($keyName);
    }
    public function getLicenseId_0() {
        return $this->id;
    }
    public function getServers_0() {
        return $this->servers;
    }
    public function isValid_0() {
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ((!$stringValidationUtil->isEmpty_1($this->getKey_1(\org\allbinary\logic\system\security\licensing\AbeClientInformationData::getInstance_0()->KEY)))) {
            return true;
        }
        return false;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $BREAK = '<br/>';
        $stringBuffer->append_1('License Id: ');
        $stringBuffer->append_1($this->getLicenseId_0());
        $stringBuffer->append_1($BREAK);
        $stringBuffer->append_1('Is Valid: ');
        $stringBuffer->appendboolean_1($this->isValid_0());
        $stringBuffer->append_1($BREAK);
        $stringBuffer->append_1('Keys: ');
        $stringBuffer->append_1($this->hashtable->toString_0());
        $stringBuffer->append_1($BREAK);
        $serverVector = $this->getServers_0();
        $size = $serverVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextServerString = $serverVector->get_1($index);
            $stringBuffer->append_1('Server: ');
            $stringBuffer->append_1($nextServerString);
            $stringBuffer->append_1($BREAK);
        }
        return $stringBuffer->toString_0();
    }
    public function setSpecial_1($special) {
        $this->special = $special;
    }
    public function getSpecial_0() {
        return $this->special;
    }
    public function getLicenseType_0() {
        return $this->licenseType;
    }
}

\org\allbinary\logic\system\security\licensing\AbeClientLicense::jclinit();

