<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "beneficio_tipoinfo.php" ?>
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
$beneficio_tipo_list = new cbeneficio_tipo_list();
$Page =& $beneficio_tipo_list;

// Page init
$beneficio_tipo_list->Page_Init();

// Page main
$beneficio_tipo_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($beneficio_tipo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var beneficio_tipo_list = new ew_Page("beneficio_tipo_list");

// page properties
beneficio_tipo_list.PageID = "list"; // page ID
beneficio_tipo_list.FormID = "fbeneficio_tipolist"; // form ID
var EW_PAGE_ID = beneficio_tipo_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
beneficio_tipo_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
beneficio_tipo_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
beneficio_tipo_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($beneficio_tipo->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$beneficio_tipo_list->lTotalRecs = $beneficio_tipo->SelectRecordCount();
	} else {
		if ($rs = $beneficio_tipo_list->LoadRecordset())
			$beneficio_tipo_list->lTotalRecs = $rs->RecordCount();
	}
	$beneficio_tipo_list->lStartRec = 1;
	if ($beneficio_tipo_list->lDisplayRecs <= 0 || ($beneficio_tipo->Export <> "" && $beneficio_tipo->ExportAll)) // Display all records
		$beneficio_tipo_list->lDisplayRecs = $beneficio_tipo_list->lTotalRecs;
	if (!($beneficio_tipo->Export <> "" && $beneficio_tipo->ExportAll))
		$beneficio_tipo_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $beneficio_tipo_list->LoadRecordset($beneficio_tipo_list->lStartRec-1, $beneficio_tipo_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $beneficio_tipo->TableCaption() ?>
<?php if ($beneficio_tipo->Export == "" && $beneficio_tipo->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficio_tipo_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($beneficio_tipo->Export == "" && $beneficio_tipo->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(beneficio_tipo_list);" style="text-decoration: none;"><img id="beneficio_tipo_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="beneficio_tipo_list_SearchPanel">
<form name="fbeneficio_tipolistsrch" id="fbeneficio_tipolistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="beneficio_tipo">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($beneficio_tipo->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $beneficio_tipo_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($beneficio_tipo->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($beneficio_tipo->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($beneficio_tipo->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$beneficio_tipo_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fbeneficio_tipolist" id="fbeneficio_tipolist" class="ewForm" action="" method="post">
<div id="gmp_beneficio_tipo" class="ewGridMiddlePanel">
<?php if ($beneficio_tipo_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $beneficio_tipo->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$beneficio_tipo_list->RenderListOptions();

// Render list options (header, left)
$beneficio_tipo_list->ListOptions->Render("header", "left");
?>
<?php if ($beneficio_tipo->bti_cod->Visible) { // bti_cod ?>
	<?php if ($beneficio_tipo->SortUrl($beneficio_tipo->bti_cod) == "") { ?>
		<td><?php echo $beneficio_tipo->bti_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $beneficio_tipo->SortUrl($beneficio_tipo->bti_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $beneficio_tipo->bti_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($beneficio_tipo->bti_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($beneficio_tipo->bti_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($beneficio_tipo->bti_nom->Visible) { // bti_nom ?>
	<?php if ($beneficio_tipo->SortUrl($beneficio_tipo->bti_nom) == "") { ?>
		<td><?php echo $beneficio_tipo->bti_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $beneficio_tipo->SortUrl($beneficio_tipo->bti_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $beneficio_tipo->bti_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($beneficio_tipo->bti_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($beneficio_tipo->bti_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($beneficio_tipo->bti_des->Visible) { // bti_des ?>
	<?php if ($beneficio_tipo->SortUrl($beneficio_tipo->bti_des) == "") { ?>
		<td><?php echo $beneficio_tipo->bti_des->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $beneficio_tipo->SortUrl($beneficio_tipo->bti_des) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $beneficio_tipo->bti_des->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($beneficio_tipo->bti_des->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($beneficio_tipo->bti_des->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($beneficio_tipo->bti_uni_cod->Visible) { // bti_uni_cod ?>
	<?php if ($beneficio_tipo->SortUrl($beneficio_tipo->bti_uni_cod) == "") { ?>
		<td><?php echo $beneficio_tipo->bti_uni_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $beneficio_tipo->SortUrl($beneficio_tipo->bti_uni_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $beneficio_tipo->bti_uni_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($beneficio_tipo->bti_uni_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($beneficio_tipo->bti_uni_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$beneficio_tipo_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($beneficio_tipo->ExportAll && $beneficio_tipo->Export <> "") {
	$beneficio_tipo_list->lStopRec = $beneficio_tipo_list->lTotalRecs;
} else {
	$beneficio_tipo_list->lStopRec = $beneficio_tipo_list->lStartRec + $beneficio_tipo_list->lDisplayRecs - 1; // Set the last record to display
}
$beneficio_tipo_list->lRecCount = $beneficio_tipo_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $beneficio_tipo_list->lStartRec > 1)
		$rs->Move($beneficio_tipo_list->lStartRec - 1);
}

// Initialize aggregate
$beneficio_tipo->RowType = EW_ROWTYPE_AGGREGATEINIT;
$beneficio_tipo_list->RenderRow();
$beneficio_tipo_list->lRowCnt = 0;
while (($beneficio_tipo->CurrentAction == "gridadd" || !$rs->EOF) &&
	$beneficio_tipo_list->lRecCount < $beneficio_tipo_list->lStopRec) {
	$beneficio_tipo_list->lRecCount++;
	if (intval($beneficio_tipo_list->lRecCount) >= intval($beneficio_tipo_list->lStartRec)) {
		$beneficio_tipo_list->lRowCnt++;

	// Init row class and style
	$beneficio_tipo->CssClass = "";
	$beneficio_tipo->CssStyle = "";
	$beneficio_tipo->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($beneficio_tipo->CurrentAction == "gridadd") {
		$beneficio_tipo_list->LoadDefaultValues(); // Load default values
	} else {
		$beneficio_tipo_list->LoadRowValues($rs); // Load row values
	}
	$beneficio_tipo->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$beneficio_tipo_list->RenderRow();

	// Render list options
	$beneficio_tipo_list->RenderListOptions();
?>
	<tr<?php echo $beneficio_tipo->RowAttributes() ?>>
<?php

// Render list options (body, left)
$beneficio_tipo_list->ListOptions->Render("body", "left");
?>
	<?php if ($beneficio_tipo->bti_cod->Visible) { // bti_cod ?>
		<td<?php echo $beneficio_tipo->bti_cod->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_cod->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($beneficio_tipo->bti_nom->Visible) { // bti_nom ?>
		<td<?php echo $beneficio_tipo->bti_nom->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_nom->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($beneficio_tipo->bti_des->Visible) { // bti_des ?>
		<td<?php echo $beneficio_tipo->bti_des->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_des->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_des->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($beneficio_tipo->bti_uni_cod->Visible) { // bti_uni_cod ?>
		<td<?php echo $beneficio_tipo->bti_uni_cod->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_uni_cod->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_uni_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$beneficio_tipo_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($beneficio_tipo->CurrentAction <> "gridadd")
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
<?php if ($beneficio_tipo->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($beneficio_tipo->CurrentAction <> "gridadd" && $beneficio_tipo->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($beneficio_tipo_list->Pager)) $beneficio_tipo_list->Pager = new cPrevNextPager($beneficio_tipo_list->lStartRec, $beneficio_tipo_list->lDisplayRecs, $beneficio_tipo_list->lTotalRecs) ?>
<?php if ($beneficio_tipo_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($beneficio_tipo_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $beneficio_tipo_list->PageUrl() ?>start=<?php echo $beneficio_tipo_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($beneficio_tipo_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $beneficio_tipo_list->PageUrl() ?>start=<?php echo $beneficio_tipo_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $beneficio_tipo_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($beneficio_tipo_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $beneficio_tipo_list->PageUrl() ?>start=<?php echo $beneficio_tipo_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($beneficio_tipo_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $beneficio_tipo_list->PageUrl() ?>start=<?php echo $beneficio_tipo_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $beneficio_tipo_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $beneficio_tipo_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $beneficio_tipo_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $beneficio_tipo_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($beneficio_tipo_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($beneficio_tipo_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="beneficio_tipo">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($beneficio_tipo_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($beneficio_tipo_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($beneficio_tipo_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($beneficio_tipo->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($beneficio_tipo_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $beneficio_tipo_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($beneficio_tipo->Export == "" && $beneficio_tipo->CurrentAction == "") { ?>
<?php } ?>
<?php if ($beneficio_tipo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$beneficio_tipo_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cbeneficio_tipo_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'beneficio_tipo';

	// Page object name
	var $PageObjName = 'beneficio_tipo_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) $PageUrl .= "t=" . $beneficio_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($beneficio_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($beneficio_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cbeneficio_tipo_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (beneficio_tipo)
		$GLOBALS["beneficio_tipo"] = new cbeneficio_tipo();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["beneficio_tipo"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "beneficio_tipodelete.php";
		$this->MultiUpdateUrl = "beneficio_tipoupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'beneficio_tipo', TRUE);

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
		global $beneficio_tipo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$beneficio_tipo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$beneficio_tipo->Export = $_POST["exporttype"];
		} else {
			$beneficio_tipo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $beneficio_tipo->Export; // Get export parameter, used in header
		$gsExportFile = $beneficio_tipo->TableVar; // Get export file, used in header
		if ($beneficio_tipo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($beneficio_tipo->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $beneficio_tipo;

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
			$beneficio_tipo->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($beneficio_tipo->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $beneficio_tipo->getRecordsPerPage(); // Restore from Session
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
		$beneficio_tipo->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$beneficio_tipo->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$beneficio_tipo->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $beneficio_tipo->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$beneficio_tipo->setSessionWhere($sFilter);
		$beneficio_tipo->CurrentFilter = "";

		// Export data only
		if (in_array($beneficio_tipo->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($beneficio_tipo->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $beneficio_tipo;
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
			$beneficio_tipo->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $beneficio_tipo;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $beneficio_tipo->bti_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $beneficio_tipo->bti_des, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $beneficio_tipo->bti_obs, $Keyword);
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
		global $Security, $beneficio_tipo;
		$sSearchStr = "";
		$sSearchKeyword = $beneficio_tipo->BasicSearchKeyword;
		$sSearchType = $beneficio_tipo->BasicSearchType;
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
			$beneficio_tipo->setSessionBasicSearchKeyword($sSearchKeyword);
			$beneficio_tipo->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $beneficio_tipo;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$beneficio_tipo->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $beneficio_tipo;
		$beneficio_tipo->setSessionBasicSearchKeyword("");
		$beneficio_tipo->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $beneficio_tipo;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$beneficio_tipo->BasicSearchKeyword = $beneficio_tipo->getSessionBasicSearchKeyword();
			$beneficio_tipo->BasicSearchType = $beneficio_tipo->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $beneficio_tipo;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$beneficio_tipo->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$beneficio_tipo->CurrentOrderType = @$_GET["ordertype"];
			$beneficio_tipo->UpdateSort($beneficio_tipo->bti_cod); // bti_cod
			$beneficio_tipo->UpdateSort($beneficio_tipo->bti_nom); // bti_nom
			$beneficio_tipo->UpdateSort($beneficio_tipo->bti_des); // bti_des
			$beneficio_tipo->UpdateSort($beneficio_tipo->bti_uni_cod); // bti_uni_cod
			$beneficio_tipo->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $beneficio_tipo;
		$sOrderBy = $beneficio_tipo->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($beneficio_tipo->SqlOrderBy() <> "") {
				$sOrderBy = $beneficio_tipo->SqlOrderBy();
				$beneficio_tipo->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $beneficio_tipo;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$beneficio_tipo->setSessionOrderBy($sOrderBy);
				$beneficio_tipo->bti_cod->setSort("");
				$beneficio_tipo->bti_nom->setSort("");
				$beneficio_tipo->bti_des->setSort("");
				$beneficio_tipo->bti_uni_cod->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $beneficio_tipo;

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
		if ($beneficio_tipo->Export <> "" ||
			$beneficio_tipo->CurrentAction == "gridadd" ||
			$beneficio_tipo->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $beneficio_tipo;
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
		global $Security, $Language, $beneficio_tipo;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $beneficio_tipo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$beneficio_tipo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$beneficio_tipo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $beneficio_tipo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$beneficio_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $beneficio_tipo;
		$beneficio_tipo->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$beneficio_tipo->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $beneficio_tipo;

		// Call Recordset Selecting event
		$beneficio_tipo->Recordset_Selecting($beneficio_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $beneficio_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$beneficio_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $beneficio_tipo;
		$sFilter = $beneficio_tipo->KeyFilter();

		// Call Row Selecting event
		$beneficio_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$beneficio_tipo->CurrentFilter = $sFilter;
		$sSql = $beneficio_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$beneficio_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $beneficio_tipo;
		$beneficio_tipo->bti_cod->setDbValue($rs->fields('bti_cod'));
		$beneficio_tipo->bti_nom->setDbValue($rs->fields('bti_nom'));
		$beneficio_tipo->bti_des->setDbValue($rs->fields('bti_des'));
		$beneficio_tipo->bti_obs->setDbValue($rs->fields('bti_obs'));
		$beneficio_tipo->bti_uni_cod->setDbValue($rs->fields('bti_uni_cod'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $beneficio_tipo;

		// Initialize URLs
		$this->ViewUrl = $beneficio_tipo->ViewUrl();
		$this->EditUrl = $beneficio_tipo->EditUrl();
		$this->InlineEditUrl = $beneficio_tipo->InlineEditUrl();
		$this->CopyUrl = $beneficio_tipo->CopyUrl();
		$this->InlineCopyUrl = $beneficio_tipo->InlineCopyUrl();
		$this->DeleteUrl = $beneficio_tipo->DeleteUrl();

		// Call Row_Rendering event
		$beneficio_tipo->Row_Rendering();

		// Common render codes for all row types
		// bti_cod

		$beneficio_tipo->bti_cod->CellCssStyle = ""; $beneficio_tipo->bti_cod->CellCssClass = "";
		$beneficio_tipo->bti_cod->CellAttrs = array(); $beneficio_tipo->bti_cod->ViewAttrs = array(); $beneficio_tipo->bti_cod->EditAttrs = array();

		// bti_nom
		$beneficio_tipo->bti_nom->CellCssStyle = ""; $beneficio_tipo->bti_nom->CellCssClass = "";
		$beneficio_tipo->bti_nom->CellAttrs = array(); $beneficio_tipo->bti_nom->ViewAttrs = array(); $beneficio_tipo->bti_nom->EditAttrs = array();

		// bti_des
		$beneficio_tipo->bti_des->CellCssStyle = ""; $beneficio_tipo->bti_des->CellCssClass = "";
		$beneficio_tipo->bti_des->CellAttrs = array(); $beneficio_tipo->bti_des->ViewAttrs = array(); $beneficio_tipo->bti_des->EditAttrs = array();

		// bti_uni_cod
		$beneficio_tipo->bti_uni_cod->CellCssStyle = ""; $beneficio_tipo->bti_uni_cod->CellCssClass = "";
		$beneficio_tipo->bti_uni_cod->CellAttrs = array(); $beneficio_tipo->bti_uni_cod->ViewAttrs = array(); $beneficio_tipo->bti_uni_cod->EditAttrs = array();
		if ($beneficio_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// bti_cod
			$beneficio_tipo->bti_cod->ViewValue = $beneficio_tipo->bti_cod->CurrentValue;
			$beneficio_tipo->bti_cod->CssStyle = "";
			$beneficio_tipo->bti_cod->CssClass = "";
			$beneficio_tipo->bti_cod->ViewCustomAttributes = "";

			// bti_nom
			$beneficio_tipo->bti_nom->ViewValue = $beneficio_tipo->bti_nom->CurrentValue;
			$beneficio_tipo->bti_nom->CssStyle = "";
			$beneficio_tipo->bti_nom->CssClass = "";
			$beneficio_tipo->bti_nom->ViewCustomAttributes = "";

			// bti_des
			$beneficio_tipo->bti_des->ViewValue = $beneficio_tipo->bti_des->CurrentValue;
			$beneficio_tipo->bti_des->CssStyle = "";
			$beneficio_tipo->bti_des->CssClass = "";
			$beneficio_tipo->bti_des->ViewCustomAttributes = "";

			// bti_uni_cod
			if (strval($beneficio_tipo->bti_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($beneficio_tipo->bti_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$beneficio_tipo->bti_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$beneficio_tipo->bti_uni_cod->ViewValue = $beneficio_tipo->bti_uni_cod->CurrentValue;
				}
			} else {
				$beneficio_tipo->bti_uni_cod->ViewValue = NULL;
			}
			$beneficio_tipo->bti_uni_cod->CssStyle = "";
			$beneficio_tipo->bti_uni_cod->CssClass = "";
			$beneficio_tipo->bti_uni_cod->ViewCustomAttributes = "";

			// bti_cod
			$beneficio_tipo->bti_cod->HrefValue = "";
			$beneficio_tipo->bti_cod->TooltipValue = "";

			// bti_nom
			$beneficio_tipo->bti_nom->HrefValue = "";
			$beneficio_tipo->bti_nom->TooltipValue = "";

			// bti_des
			$beneficio_tipo->bti_des->HrefValue = "";
			$beneficio_tipo->bti_des->TooltipValue = "";

			// bti_uni_cod
			$beneficio_tipo->bti_uni_cod->HrefValue = "";
			$beneficio_tipo->bti_uni_cod->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($beneficio_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$beneficio_tipo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $beneficio_tipo;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $beneficio_tipo->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($beneficio_tipo->ExportAll) {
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
		if ($beneficio_tipo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($beneficio_tipo, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($beneficio_tipo->bti_cod);
				$ExportDoc->ExportCaption($beneficio_tipo->bti_nom);
				$ExportDoc->ExportCaption($beneficio_tipo->bti_des);
				$ExportDoc->ExportCaption($beneficio_tipo->bti_uni_cod);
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
				$beneficio_tipo->CssClass = "";
				$beneficio_tipo->CssStyle = "";
				$beneficio_tipo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($beneficio_tipo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('bti_cod', $beneficio_tipo->bti_cod->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
					$XmlDoc->AddField('bti_nom', $beneficio_tipo->bti_nom->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
					$XmlDoc->AddField('bti_des', $beneficio_tipo->bti_des->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
					$XmlDoc->AddField('bti_uni_cod', $beneficio_tipo->bti_uni_cod->ExportValue($beneficio_tipo->Export, $beneficio_tipo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($beneficio_tipo->bti_cod);
					$ExportDoc->ExportField($beneficio_tipo->bti_nom);
					$ExportDoc->ExportField($beneficio_tipo->bti_des);
					$ExportDoc->ExportField($beneficio_tipo->bti_uni_cod);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($beneficio_tipo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($beneficio_tipo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($beneficio_tipo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($beneficio_tipo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($beneficio_tipo->ExportReturnUrl());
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
