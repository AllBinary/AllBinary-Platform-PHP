<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom\document;

class DocumentToNode extends \java\lang\Object_ {
    public static $jci_DocumentToNode = false;
    public static $XMLROOT = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
    public static $XMLROOTSTART = '<?xml';
    public static $XMLROOTEND = '?>';
    public static $XMLJSPROOTSTART = '<jsp:root';
    public static $XMLEND = '>';
    public static $XMLJSPROOTENDSTART = '</jsp:root';

    public static function jclinit() {
        if (self::$jci_DocumentToNode) {
            return;
        }
        self::$jci_DocumentToNode = true;
    }

    public function initFields_DocumentToNode() {
        return $this;
    }
    public function jinit_DocumentToNode_0() {
        $this->jinit_Object_0();
        $this->initFields_DocumentToNode();
        return $this;
    }
    public static function convertDocumentToNodeString_1($documentString) {
        $documentString = \org\allbinary\data\tree\dom\document\DocumentToNode::remove_3($documentString, self::$XMLJSPROOTSTART, self::$XMLEND);
        $documentString = \org\allbinary\data\tree\dom\document\DocumentToNode::remove_3($documentString, self::$XMLJSPROOTENDSTART, self::$XMLEND);
        $replaceXmlRoot = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2(self::$XMLROOT, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        return $replaceXmlRoot->all_1($documentString);
    }
    public static function removeXmlDefinitionFromDocumentString_1($documentString) {
        return \org\allbinary\data\tree\dom\document\DocumentToNode::remove_3($documentString, self::$XMLROOTSTART, self::$XMLROOTEND);
    }
    public static function remove_3($documentString, $start, $end) {
        $startIndex = 0;
        while (((($startIndex = \JS::indexOf_1($documentString, $start))) != -1)) {
            if (($startIndex >= 0)) {
                $endIndex = \JS::indexOf_2($documentString, $end, $startIndex);
                if (($endIndex >= 0)) {
                    $startString = \JS::substring_2($documentString, 0, $startIndex);
                    $resultString = \JS::substring_1($documentString, \JR::i32($endIndex + 1));
                    return (\JR::s($startString) . \JR::s($resultString));
                }
            }
        }
        return $documentString;
    }
}

\org\allbinary\data\tree\dom\document\DocumentToNode::jclinit();

