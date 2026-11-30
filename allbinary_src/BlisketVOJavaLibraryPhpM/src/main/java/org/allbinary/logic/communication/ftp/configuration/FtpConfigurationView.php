<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\ftp\configuration;

class FtpConfigurationView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $ftpConfigurationInterface = null;
    public static $jci_FtpConfigurationView = false;

    public static function jclinit() {
        if (self::$jci_FtpConfigurationView) {
            return;
        }
        self::$jci_FtpConfigurationView = true;
    }

    public function initFields_FtpConfigurationView() {
        return $this;
    }
    public function jinit_FtpConfigurationView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_FtpConfigurationView();
        $this->setFtpConfigurationInterface_1((new \org\allbinary\logic\communication\ftp\configuration\FtpConfiguration())->jinit_FtpConfiguration_0());
        $chileNodeList = $node->getChildNodes_0();
        $server = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$SERVER, $chileNodeList);
        $this->getFtpConfigurationInterface_0()->setServer_1($server);
        $userName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$USERNAME, $chileNodeList);
        $this->getFtpConfigurationInterface_0()->setUserName_1($userName);
        $password = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$PASSWORD, $chileNodeList);
        $this->getFtpConfigurationInterface_0()->setPassword_1($password);
        $path = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$PATH, $chileNodeList);
        $this->getFtpConfigurationInterface_0()->setPath_1($path);
        return $this;
    }
    public function jinit_FtpConfigurationView_1_FtpConfigurationInterface($ftpConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_FtpConfigurationView();
        $this->setFtpConfigurationInterface_1($ftpConfigurationInterface);
        return $this;
    }
    public function toXmlNode_1($document) {
        $ftpConfigurationMapping = (new \org\allbinary\logic\communication\ftp\configuration\FtpConfigurationMapping())->jinit_FtpConfigurationMapping_1($this->getFtpConfigurationInterface_0());
        $hashMap = $ftpConfigurationMapping->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$NAME, $hashMap);
        return $node;
    }
    public function getFtpConfigurationInterface_0() {
        return $this->ftpConfigurationInterface;
    }
    public function setFtpConfigurationInterface_1($ftpConfigurationInterface) {
        $this->ftpConfigurationInterface = $ftpConfigurationInterface;
    }
    public function jinit_FtpConfigurationView_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_FtpConfigurationView_1_Node($a1);
        }
        if (\JR::isA($a1, 'FtpConfigurationInterface')) {
            return $this->jinit_FtpConfigurationView_1_FtpConfigurationInterface($a1);
        }
        return $this->jinit_FtpConfigurationView_1_Node($a1);
    }
}

\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationView::jclinit();

