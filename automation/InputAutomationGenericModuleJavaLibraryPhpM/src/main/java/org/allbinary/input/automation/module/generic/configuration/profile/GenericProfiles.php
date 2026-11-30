<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile;

class GenericProfiles extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface, \org\allbinary\data\tree\dom\document\mapping\DomDocumentMappingInterface {
    public $logUtil = null;
    public $hashMap = null;
    public $profilesDefaultListModelHelper = null;
    public $fileName = null;
    public static $jci_GenericProfiles = false;
    public static $DEFAULT_PROFILES_PATH = './modules/configs/profiles/';
    public static $DEFAULT_PROFILE_ACTIONS_PATH = null;
    public static $DEFAULT_FILE = null;

    public static function jclinit() {
        if (self::$jci_GenericProfiles) {
            return;
        }
        self::$jci_GenericProfiles = true;
        self::$DEFAULT_PROFILE_ACTIONS_PATH = (\JR::s(self::$DEFAULT_PROFILES_PATH) . 'actions/');
        self::$DEFAULT_FILE = (\JR::s(self::$DEFAULT_PROFILES_PATH) . 'profiles.xml');
    }

    public function initFields_GenericProfiles() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericProfiles_1($fileName) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfiles();
        $this->fileName = $fileName;
        $this->profilesDefaultListModelHelper = (new \org\allbinary\input\automation\module\DefaultListModelHelper())->jinit_DefaultListModelHelper_0();
        $this->hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        if ((new \java\io\File())->jinit_File_1($fileName)->isFile_0()) {
            $bytes = \JR::newArray(100000, 0);
            $idFile = (new \java\io\FileInputStream())->jinit_FileInputStream_1($fileName);
            $length = $idFile->read_1($bytes);
            $data = \JR::newString($bytes);
            $endIndex = \JS::lastIndexOf_1($data, 62);
            $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1(\JS::substring_2($data, 0, \JR::i32($endIndex + 1)));
            $nodeList = $document->getElementsByTagName_1(\org\allbinary\input\automation\module\generic\configuration\profile\GenericProfilesData::$NAME);
            $this->logUtil->putF_3(('Number Of Profiles Specified: ' . \JR::str($nodeList->getLength_0())), $this, 'Contructor');
            if (($nodeList !== null)) {
                $this->initProfiles_1($nodeList->item_1(0));
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((\JR::s(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$NAME) . ' Name Node Node Children')));
            }
            $this->logUtil->putF_3((('Loaded: ' . ($this->hashMap->size_0())) . ' Configuration Profile Actions'), $this, 'Contructor');
        } else {
            $this->logUtil->putF_3(('No Generic Profile: ' . \JR::s($fileName)), $this, 'Contructor');
        }
        $this->getDefaultListModelHelper_0()->initDefaultModelList_0();
        return $this;
    }
    public function initProfiles_1($node) {
        $nodeList = $node->getChildNodes_0();
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $profileNameNode = $nodeList->item_1($index);
            if ((\JV::compareTo_1($profileNameNode->getNodeName_0(), \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileData::$NAME) == 0)) {
                $genericProfile = (new \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfile())->jinit_GenericProfile_1($profileNameNode);
                $this->hashMap->put_2($genericProfile->getName_0(), $genericProfile);
                $this->getDefaultListModelHelper_0()->add_1($genericProfile->getName_0());
            }
        }
    }
    public function getDefaultListModelHelper_0() {
        return $this->profilesDefaultListModelHelper;
    }
    public function get_1($name) {
        $genericProfile = $this->hashMap->get_1($name);
        if (($genericProfile === null)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3(((('No Generic Profile Named: ' . \JR::s($name)) . ' availability was: ') . \JR::str($this->hashMap)), $this, $commonStrings->GET);
        }
        return $genericProfile;
    }
    public function add_1($name) {
        $this->hashMap->put_2($name, (new \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfile())->jinit_GenericProfile_1($name));
        $this->getDefaultListModelHelper_0()->add_1($name);
        $this->getDefaultListModelHelper_0()->initDefaultModelList_0();
        $this->save_0();
    }
    public function remove_1($name) {
        $this->hashMap->remove_1($name);
        $this->getDefaultListModelHelper_0()->remove_1($name);
        $this->getDefaultListModelHelper_0()->initDefaultModelList_0();
        $this->save_0();
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\module\generic\configuration\profile\GenericProfilesData::$NAME);
        $set = $this->hashMap->keySet_0();
        $nameArray = $set->toArray_0();
        $size = \count($nameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $genericProfile = $this->hashMap->get_1($nameArray[$index]);
            $node->appendChild_1($genericProfile->toXmlNode_1($document));
        }
        return $node;
    }
    public function toXmlDoc_0() {
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
        $node = $this->toXmlNode_1($document);
        $document->appendChild_1($node);
        return $document;
    }
    public function save_0() {
        $idFile = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1($this->fileName);
        $idOutData = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($idFile);
        $documentString = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->toXmlDoc_0());
        $idOutData->writeBytes_1($documentString);
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\GenericProfiles::jclinit();

