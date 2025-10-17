<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_subareainfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$contacto_subarea_list = new ccontacto_subarea_list();
$Page =& $contacto_subarea_list;

// Page init
$contacto_subarea_list->Page_Init();

// Page main
$contacto_subarea_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($contacto_subarea->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_subarea_list = new ew_Page("contacto_subarea_list");

// page properties
contacto_subarea_list.PageID = "list"; // page ID
contacto_subarea_list.FormID = "fcontacto_subarealist"; // form ID
var EW_PAGE_ID = contacto_subarea_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
contacto_subarea_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_subarea_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_subarea_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php } ?>
<?php if ($contacto_subarea->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$contacto_subarea_list->lTotalRecs = $contacto_subarea->SelectRecordCount();
	} else {
		if ($rs = $contacto_subarea_list->LoadRecordset())
			$contacto_subarea_list->lTotalRecs = $rs->RecordCount();
	}
	$contacto_subarea_list->lStartRec = 1;
	if ($contacto_subarea_list->lDisplayRecs <= 0 || ($contacto_subarea->Export <> "" && $contacto_subarea->ExportAll)) // Display all records
		$contacto_subarea_list->lDisplayRecs = $contacto_subarea_list->lTotalRecs;
	if (!($contacto_subarea->Export <> "" && $contacto_subarea->ExportAll))
		$contacto_subarea_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $contacto_subarea_list->LoadRecordset($contacto_subarea_list->lStartRec-1, $contacto_subarea_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_subarea->TableCaption() ?>
<?php if ($contacto_subarea->Export == "" && $contacto_subarea->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subarea_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($contacto_subarea->Export == "" && $contacto_subarea->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(contacto_subarea_list);" style="text-decoration: none;"><img id="contacto_subarea_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="contacto_subarea_list_SearchPanel">
<form name="fcontacto_subarealistsrch" id="fcontacto_subarealistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="contacto_subarea">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($contacto_subarea->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $contacto_subarea_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($contacto_subarea->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($contacto_subarea->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($contacto_subarea->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_subarea_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fcontacto_subarealist" id="fcontacto_subarealist" class="ewForm" action="" method="post">
<div id="gmp_contacto_subarea" class="ewGridMiddlePanel">
<?php if ($contacto_subarea_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $contacto_subarea->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$contacto_subarea_list->RenderListOptions();

// Render list options (header, left)
$contacto_subarea_list->ListOptions->Render("header", "left");
?>
<?php if ($contacto_subarea->csa_cod->Visible) { // csa_cod ?>
	<?php if ($contacto_subarea->SortUrl($contacto_subarea->csa_cod) == "") { ?>
		<td><?php echo $contacto_subarea->csa_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $contacto_subarea->SortUrl($contacto_subarea->csa_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $contacto_subarea->csa_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($contacto_subarea->csa_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($contacto_subarea->csa_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($contacto_subarea->csa_car_cod->Visible) { // csa_car_cod ?>
	<?php if ($contacto_subarea->SortUrl($contacto_subarea->csa_car_cod) == "") { ?>
		<td><?php echo $contacto_subarea->csa_car_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $contacto_subarea->SortUrl($contacto_subarea->csa_car_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $contacto_subarea->csa_car_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($contacto_subarea->csa_car_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($contacto_subarea->csa_car_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($contacto_subarea->csa_nom->Visible) { // csa_nom ?>
	<?php if ($contacto_subarea->SortUrl($contacto_subarea->csa_nom) == "") { ?>
		<td><?php echo $contacto_subarea->csa_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $contacto_subarea->SortUrl($contacto_subarea->csa_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $contacto_subarea->csa_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($contacto_subarea->csa_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($contacto_subarea->csa_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($contacto_subarea->csa_des->Visible) { // csa_des ?>
	<?php if ($contacto_subarea->SortUrl($contacto_subarea->csa_des) == "") { ?>
		<td><?php echo $contacto_subarea->csa_des->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $contacto_subarea->SortUrl($contacto_subarea->csa_des) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $contacto_subarea->csa_des->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($contacto_subarea->csa_des->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($contacto_subarea->csa_des->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$contacto_subarea_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($contacto_subarea->ExportAll && $contacto_subarea->Export <> "") {
	$contacto_subarea_list->lStopRec = $contacto_subarea_list->lTotalRecs;
} else {
	$contacto_subarea_list->lStopRec = $contacto_subarea_list->lStartRec + $contacto_subarea_list->lDisplayRecs - 1; // Set the last record to display
}
$contacto_subarea_list->lRecCount = $contacto_subarea_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $contacto_subarea_list->lStartRec > 1)
		$rs->Move($contacto_subarea_list->lStartRec - 1);
}

// Initialize aggregate
$contacto_subarea->RowType = EW_ROWTYPE_AGGREGATEINIT;
$contacto_subarea_list->RenderRow();
$contacto_subarea_list->lRowCnt = 0;
while (($contacto_subarea->CurrentAction == "gridadd" || !$rs->EOF) &&
	$contacto_subarea_list->lRecCount < $contacto_subarea_list->lStopRec) {
	$contacto_subarea_list->lRecCount++;
	if (intval($contacto_subarea_list->lRecCount) >= intval($contacto_subarea_list->lStartRec)) {
		$contacto_subarea_list->lRowCnt++;

	// Init row class and style
	$contacto_subarea->CssClass = "";
	$contacto_subarea->CssStyle = "";
	$contacto_subarea->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($contacto_subarea->CurrentAction == "gridadd") {
		$contacto_subarea_list->LoadDefaultValues(); // Load default values
	} else {
		$contacto_subarea_list->LoadRowValues($rs); // Load row values
	}
	$contacto_subarea->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$contacto_subarea_list->RenderRow();

	// Render list options
	$contacto_subarea_list->RenderListOptions();
?>
	<tr<?php echo $contacto_subarea->RowAttributes() ?>>
<?php

// Render list options (body, left)
$contacto_subarea_list->ListOptions->Render("body", "left");
?>
	<?php if ($contacto_subarea->csa_cod->Visible) { // csa_cod ?>
		<td<?php echo $contacto_subarea->csa_cod->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_cod->ViewAttributes() ?>><?php echo $contacto_subarea->csa_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($contacto_subarea->csa_car_cod->Visible) { // csa_car_cod ?>
		<td<?php echo $contacto_subarea->csa_car_cod->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_car_cod->ViewAttributes() ?>><?php echo $contacto_subarea->csa_car_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($contacto_subarea->csa_nom->Visible) { // csa_nom ?>
		<td<?php echo $contacto_subarea->csa_nom->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_nom->ViewAttributes() ?>><?php echo $contacto_subarea->csa_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($contacto_subarea->csa_des->Visible) { // csa_des ?>
		<td<?php echo $contacto_subarea->csa_des->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_des->ViewAttributes() ?>><?php echo $contacto_subarea->csa_des->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$contacto_subarea_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($contacto_subarea->CurrentAction <> "gridadd")
		$rs->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($rs)
	$rs->Close();
?>
<?php if ($contacto_subarea->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($contacto_subarea->CurrentAction <> "gridadd" && $contacto_subarea->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($contacto_subarea_list->Pager)) $contacto_subarea_list->Pager = new cPrevNextPager($contacto_subarea_list->lStartRec, $contacto_subarea_list->lDisplayRecs, $contacto_subarea_list->lTotalRecs) ?>
<?php if ($contacto_subarea_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($contacto_subarea_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_subarea_list->PageUrl() ?>start=<?php echo $contacto_subarea_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($contacto_subarea_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_subarea_list->PageUrl() ?>start=<?php echo $contacto_subarea_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $contacto_subarea_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($contacto_subarea_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_subarea_list->PageUrl() ?>start=<?php echo $contacto_subarea_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($contacto_subarea_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $contacto_subarea_list->PageUrl() ?>start=<?php echo $contacto_subarea_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $contacto_subarea_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $contacto_subarea_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $contacto_subarea_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $contacto_subarea_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($contacto_subarea_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($contacto_subarea_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="contacto_subarea">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($contacto_subarea_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($contacto_subarea_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($contacto_subarea_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($contacto_subarea->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($contacto_subarea_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $contacto_subarea_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($contacto_subarea->Export == "" && $contacto_subarea->CurrentAction == "") { ?>
<?php } ?>
<?php if ($contacto_subarea->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$contacto_subarea_list->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_subarea_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'contacto_subarea';

	// Page object name
	var $PageObjName = 'contacto_subarea_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) $PageUrl .= "t=" . $contacto_subarea->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_subarea->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_subarea->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_subarea_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_subarea)
		$GLOBALS["contacto_subarea"] = new ccontacto_subarea();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["contacto_subarea"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "contacto_subareadelete.php";
		$this->MultiUpdateUrl = "contacto_subareaupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_subarea', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();

		// List options
		$this->ListOptions = new cListOptions();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $contacto_subarea;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$contacto_subarea->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$contacto_subarea->Export = $_POST["exporttype"];
		} else {
			$contacto_subarea->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $contacto_subarea->Export; // Get export parameter, used in header
		$gsExportFile = $contacto_subarea->TableVar; // Get export file, used in header
		if ($contacto_subarea->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($contacto_subarea->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}

	// Class variables
	var $ListOptions; // List options
	var $lDisplayRecs = 20;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $sSrchWhere = ""; // Search WHERE clause
	var $lRecCnt = 0; // Record count
	var $lEditRowCnt;
	var $lRowCnt;
	var $lRowIndex; // Row index
	var $lRecPerRow = 0;
	var $lColCnt = 0;
	var $sDbMasterFilter = ""; // Master filter
	var $sDbDetailFilter = ""; // Detail filter
	var $bMasterRecordExists;	
	var $sMultiSelectKey;
	var $RestoreSearch;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsSearchError, $Security, $contacto_subarea;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Set up records per page
			$this->SetUpDisplayRecs();

			// Handle reset command
			$this->ResetCmd();

			// Set up list options
			$this->SetupListOptions();

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$contacto_subarea->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($contacto_subarea->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $contacto_subarea->getRecordsPerPage(); // Restore from Session
		} else {
			$this->lDisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		if ($sSrchAdvanced <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchAdvanced . ")" : $sSrchAdvanced;
		if ($sSrchBasic <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchBasic. ")" : $sSrchBasic;

		// Call Recordset_Searching event
		$contacto_subarea->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$contacto_subarea->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$contacto_subarea->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $contacto_subarea->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$contacto_subarea->setSessionWhere($sFilter);
		$contacto_subarea->CurrentFilter = "";

		// Export data only
		if (in_array($contacto_subarea->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($contacto_subarea->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $contacto_subarea;
		$sWrk = @$_GET[EW_TABLE_REC_PER_PAGE];
		if ($sWrk <> "") {
			if (is_numeric($sWrk)) {
				$this->lDisplayRecs = intval($sWrk);
			} else {
				if (strtolower($sWrk) == "all") { // Display all records
					$this->lDisplayRecs = -1;
				} else {
					$this->lDisplayRecs = 20; // Non-numeric, load default
				}
			}
			$contacto_subarea->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $contacto_subarea;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $contacto_subarea->csa_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $contacto_subarea->csa_des, $Keyword);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $Keyword) {
		$sFldExpression = ($Fld->FldVirtualExpression <> "") ? $Fld->FldVirtualExpression : $Fld->FldExpression;
		$lFldDataType = ($Fld->FldIsVirtual) ? EW_DATATYPE_STRING : $Fld->FldDataType;
		if ($lFldDataType == EW_DATATYPE_NUMBER) {
			$sWrk = $sFldExpression . " = " . ew_QuotedValue($Keyword, $lFldDataType);
		} else {
			$sWrk = $sFldExpression . " LIKE " . ew_QuotedValue("%" . $Keyword . "%", $lFldDataType);
		}
		if ($Where <> "") $Where .= " OR ";
		$Where .= $sWrk;
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere() {
		global $Security, $contacto_subarea;
		$sSearchStr = "";
		$sSearchKeyword = $contacto_subarea->BasicSearchKeyword;
		$sSearchType = $contacto_subarea->BasicSearchType;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "") {
				while (strpos($sSearch, "  ") !== FALSE)
					$sSearch = str_replace("  ", " ", $sSearch);
				$arKeyword = explode(" ", trim($sSearch));
				foreach ($arKeyword as $sKeyword) {
					if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
					$sSearchStr .= "(" . $this->BasicSearchSQL($sKeyword) . ")";
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL($sSearch);
			}
		}
		if ($sSearchKeyword <> "") {
			$contacto_subarea->setSessionBasicSearchKeyword($sSearchKeyword);
			$contacto_subarea->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $contacto_subarea;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$contacto_subarea->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $contacto_subarea;
		$contacto_subarea->setSessionBasicSearchKeyword("");
		$contacto_subarea->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $contacto_subarea;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$contacto_subarea->BasicSearchKeyword = $contacto_subarea->getSessionBasicSearchKeyword();
			$contacto_subarea->BasicSearchType = $contacto_subarea->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $contacto_subarea;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$contacto_subarea->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$contacto_subarea->CurrentOrderType = @$_GET["ordertype"];
			$contacto_subarea->UpdateSort($contacto_subarea->csa_cod); // csa_cod
			$contacto_subarea->UpdateSort($contacto_subarea->csa_car_cod); // csa_car_cod
			$contacto_subarea->UpdateSort($contacto_subarea->csa_nom); // csa_nom
			$contacto_subarea->UpdateSort($contacto_subarea->csa_des); // csa_des
			$contacto_subarea->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $contacto_subarea;
		$sOrderBy = $contacto_subarea->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($contacto_subarea->SqlOrderBy() <> "") {
				$sOrderBy = $contacto_subarea->SqlOrderBy();
				$contacto_subarea->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $contacto_subarea;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$contacto_subarea->setSessionOrderBy($sOrderBy);
				$contacto_subarea->csa_cod->setSort("");
				$contacto_subarea->csa_car_cod->setSort("");
				$contacto_subarea->csa_nom->setSort("");
				$contacto_subarea->csa_des->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $contacto_subarea;

		// "view"
		$this->ListOptions->Add("view");
		$item =& $this->ListOptions->Items["view"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "edit"
		$this->ListOptions->Add("edit");
		$item =& $this->ListOptions->Items["edit"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "delete"
		$this->ListOptions->Add("delete");
		$item =& $this->ListOptions->Items["delete"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		if ($contacto_subarea->Export <> "" ||
			$contacto_subarea->CurrentAction == "gridadd" ||
			$contacto_subarea->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $contacto_subarea;
		$this->ListOptions->LoadDefault();

		// "view"
		$oListOpt =& $this->ListOptions->Items["view"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a href=\"" . $this->ViewUrl . "\">" . $Language->Phrase("ViewLink") . "</a>";

		// "edit"
		$oListOpt =& $this->ListOptions->Items["edit"];
		if ($oListOpt->Visible) {
			$oListOpt->Body = "<a href=\"" . $this->EditUrl . "\">" . $Language->Phrase("EditLink") . "</a>";
		}

		// "delete"
		$oListOpt =& $this->ListOptions->Items["delete"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a" . "" . " href=\"" . $this->DeleteUrl . "\">" . $Language->Phrase("DeleteLink") . "</a>";
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $contacto_subarea;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $contacto_subarea;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$contacto_subarea->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$contacto_subarea->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $contacto_subarea->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$contacto_subarea->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $contacto_subarea;
		$contacto_subarea->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$contacto_subarea->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $contacto_subarea;

		// Call Recordset Selecting event
		$contacto_subarea->Recordset_Selecting($contacto_subarea->CurrentFilter);

		// Load List page SQL
		$sSql = $contacto_subarea->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$contacto_subarea->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_subarea;
		$sFilter = $contacto_subarea->KeyFilter();

		// Call Row Selecting event
		$contacto_subarea->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_subarea->CurrentFilter = $sFilter;
		$sSql = $contacto_subarea->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_subarea->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_subarea;
		$contacto_subarea->csa_cod->setDbValue($rs->fields('csa_cod'));
		$contacto_subarea->csa_car_cod->setDbValue($rs->fields('csa_car_cod'));
		$contacto_subarea->csa_nom->setDbValue($rs->fields('csa_nom'));
		$contacto_subarea->csa_des->setDbValue($rs->fields('csa_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_subarea;

		// Initialize URLs
		$this->ViewUrl = $contacto_subarea->ViewUrl();
		$this->EditUrl = $contacto_subarea->EditUrl();
		$this->InlineEditUrl = $contacto_subarea->InlineEditUrl();
		$this->CopyUrl = $contacto_subarea->CopyUrl();
		$this->InlineCopyUrl = $contacto_subarea->InlineCopyUrl();
		$this->DeleteUrl = $contacto_subarea->DeleteUrl();

		// Call Row_Rendering event
		$contacto_subarea->Row_Rendering();

		// Common render codes for all row types
		// csa_cod

		$contacto_subarea->csa_cod->CellCssStyle = ""; $contacto_subarea->csa_cod->CellCssClass = "";
		$contacto_subarea->csa_cod->CellAttrs = array(); $contacto_subarea->csa_cod->ViewAttrs = array(); $contacto_subarea->csa_cod->EditAttrs = array();

		// csa_car_cod
		$contacto_subarea->csa_car_cod->CellCssStyle = ""; $contacto_subarea->csa_car_cod->CellCssClass = "";
		$contacto_subarea->csa_car_cod->CellAttrs = array(); $contacto_subarea->csa_car_cod->ViewAttrs = array(); $contacto_subarea->csa_car_cod->EditAttrs = array();

		// csa_nom
		$contacto_subarea->csa_nom->CellCssStyle = ""; $contacto_subarea->csa_nom->CellCssClass = "";
		$contacto_subarea->csa_nom->CellAttrs = array(); $contacto_subarea->csa_nom->ViewAttrs = array(); $contacto_subarea->csa_nom->EditAttrs = array();

		// csa_des
		$contacto_subarea->csa_des->CellCssStyle = ""; $contacto_subarea->csa_des->CellCssClass = "";
		$contacto_subarea->csa_des->CellAttrs = array(); $contacto_subarea->csa_des->ViewAttrs = array(); $contacto_subarea->csa_des->EditAttrs = array();
		if ($contacto_subarea->RowType == EW_ROWTYPE_VIEW) { // View row

			// csa_cod
			$contacto_subarea->csa_cod->ViewValue = $contacto_subarea->csa_cod->CurrentValue;
			$contacto_subarea->csa_cod->CssStyle = "";
			$contacto_subarea->csa_cod->CssClass = "";
			$contacto_subarea->csa_cod->ViewCustomAttributes = "";

			// csa_car_cod
			if (strval($contacto_subarea->csa_car_cod->CurrentValue) <> "") {
				$sFilterWrk = "`car_cod` = " . ew_AdjustSql($contacto_subarea->csa_car_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `car_nom` FROM `contacto_area`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$contacto_subarea->csa_car_cod->ViewValue = $rswrk->fields('car_nom');
					$rswrk->Close();
				} else {
					$contacto_subarea->csa_car_cod->ViewValue = $contacto_subarea->csa_car_cod->CurrentValue;
				}
			} else {
				$contacto_subarea->csa_car_cod->ViewValue = NULL;
			}
			$contacto_subarea->csa_car_cod->CssStyle = "";
			$contacto_subarea->csa_car_cod->CssClass = "";
			$contacto_subarea->csa_car_cod->ViewCustomAttributes = "";

			// csa_nom
			$contacto_subarea->csa_nom->ViewValue = $contacto_subarea->csa_nom->CurrentValue;
			$contacto_subarea->csa_nom->CssStyle = "";
			$contacto_subarea->csa_nom->CssClass = "";
			$contacto_subarea->csa_nom->ViewCustomAttributes = "";

			// csa_des
			$contacto_subarea->csa_des->ViewValue = $contacto_subarea->csa_des->CurrentValue;
			$contacto_subarea->csa_des->CssStyle = "";
			$contacto_subarea->csa_des->CssClass = "";
			$contacto_subarea->csa_des->ViewCustomAttributes = "";

			// csa_cod
			$contacto_subarea->csa_cod->HrefValue = "";
			$contacto_subarea->csa_cod->TooltipValue = "";

			// csa_car_cod
			$contacto_subarea->csa_car_cod->HrefValue = "";
			$contacto_subarea->csa_car_cod->TooltipValue = "";

			// csa_nom
			$contacto_subarea->csa_nom->HrefValue = "";
			$contacto_subarea->csa_nom->TooltipValue = "";

			// csa_des
			$contacto_subarea->csa_des->HrefValue = "";
			$contacto_subarea->csa_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($contacto_subarea->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_subarea->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $contacto_subarea;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $contacto_subarea->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($contacto_subarea->ExportAll) {
			$this->lDisplayRecs = $this->lTotalRecs;
			$this->lStopRec = $this->lTotalRecs;
		} else { // Export one page only
			$this->SetUpStartRec(); // Set up start record position

			// Set the last record to display
			if ($this->lDisplayRecs < 0) {
				$this->lStopRec = $this->lTotalRecs;
			} else {
				$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
			}
		}
		if ($bSelectLimit)
			$rs = $this->LoadRecordset($this->lStartRec-1, $this->lDisplayRecs);
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($contacto_subarea->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($contacto_subarea, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($contacto_subarea->csa_cod);
				$ExportDoc->ExportCaption($contacto_subarea->csa_car_cod);
				$ExportDoc->ExportCaption($contacto_subarea->csa_nom);
				$ExportDoc->ExportCaption($contacto_subarea->csa_des);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$contacto_subarea->CssClass = "";
				$contacto_subarea->CssStyle = "";
				$contacto_subarea->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($contacto_subarea->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('csa_cod', $contacto_subarea->csa_cod->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
					$XmlDoc->AddField('csa_car_cod', $contacto_subarea->csa_car_cod->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
					$XmlDoc->AddField('csa_nom', $contacto_subarea->csa_nom->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
					$XmlDoc->AddField('csa_des', $contacto_subarea->csa_des->ExportValue($contacto_subarea->Export, $contacto_subarea->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($contacto_subarea->csa_cod);
					$ExportDoc->ExportField($contacto_subarea->csa_car_cod);
					$ExportDoc->ExportField($contacto_subarea->csa_nom);
					$ExportDoc->ExportField($contacto_subarea->csa_des);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($contacto_subarea->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($contacto_subarea->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($contacto_subarea->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($contacto_subarea->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($contacto_subarea->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}

	// ListOptions Load event
	function ListOptions_Load() {

		// Example: 
		//$this->ListOptions->Add("new");
		//$this->ListOptions->Items["new"]->OnLeft = TRUE; // Link on left
		//$this->ListOptions->MoveItem("new", 0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}
}
?>
