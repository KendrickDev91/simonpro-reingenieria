<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "componenteinfo.php" ?>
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
$componente_list = new ccomponente_list();
$Page =& $componente_list;

// Page init
$componente_list->Page_Init();

// Page main
$componente_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($componente->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var componente_list = new ew_Page("componente_list");

// page properties
componente_list.PageID = "list"; // page ID
componente_list.FormID = "fcomponentelist"; // form ID
var EW_PAGE_ID = componente_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
componente_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
componente_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
componente_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($componente->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$componente_list->lTotalRecs = $componente->SelectRecordCount();
	} else {
		if ($rs = $componente_list->LoadRecordset())
			$componente_list->lTotalRecs = $rs->RecordCount();
	}
	$componente_list->lStartRec = 1;
	if ($componente_list->lDisplayRecs <= 0 || ($componente->Export <> "" && $componente->ExportAll)) // Display all records
		$componente_list->lDisplayRecs = $componente_list->lTotalRecs;
	if (!($componente->Export <> "" && $componente->ExportAll))
		$componente_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $componente_list->LoadRecordset($componente_list->lStartRec-1, $componente_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $componente->TableCaption() ?>
<?php if ($componente->Export == "" && $componente->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $componente_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $componente_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $componente_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $componente_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($componente->Export == "" && $componente->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(componente_list);" style="text-decoration: none;"><img id="componente_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="componente_list_SearchPanel">
<form name="fcomponentelistsrch" id="fcomponentelistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="componente">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($componente->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $componente_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($componente->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($componente->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($componente->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$componente_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fcomponentelist" id="fcomponentelist" class="ewForm" action="" method="post">
<div id="gmp_componente" class="ewGridMiddlePanel">
<?php if ($componente_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $componente->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$componente_list->RenderListOptions();

// Render list options (header, left)
$componente_list->ListOptions->Render("header", "left");
?>
<?php if ($componente->cmp_cod->Visible) { // cmp_cod ?>
	<?php if ($componente->SortUrl($componente->cmp_cod) == "") { ?>
		<td><?php echo $componente->cmp_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $componente->SortUrl($componente->cmp_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $componente->cmp_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($componente->cmp_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($componente->cmp_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($componente->cmp_nom->Visible) { // cmp_nom ?>
	<?php if ($componente->SortUrl($componente->cmp_nom) == "") { ?>
		<td><?php echo $componente->cmp_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $componente->SortUrl($componente->cmp_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $componente->cmp_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($componente->cmp_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($componente->cmp_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($componente->cmp_obs->Visible) { // cmp_obs ?>
	<?php if ($componente->SortUrl($componente->cmp_obs) == "") { ?>
		<td><?php echo $componente->cmp_obs->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $componente->SortUrl($componente->cmp_obs) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $componente->cmp_obs->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($componente->cmp_obs->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($componente->cmp_obs->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($componente->cmp_fin->Visible) { // cmp_fin ?>
	<?php if ($componente->SortUrl($componente->cmp_fin) == "") { ?>
		<td><?php echo $componente->cmp_fin->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $componente->SortUrl($componente->cmp_fin) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $componente->cmp_fin->FldCaption() ?></td><td style="width: 10px;"><?php if ($componente->cmp_fin->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($componente->cmp_fin->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($componente->cmp_ffi->Visible) { // cmp_ffi ?>
	<?php if ($componente->SortUrl($componente->cmp_ffi) == "") { ?>
		<td><?php echo $componente->cmp_ffi->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $componente->SortUrl($componente->cmp_ffi) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $componente->cmp_ffi->FldCaption() ?></td><td style="width: 10px;"><?php if ($componente->cmp_ffi->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($componente->cmp_ffi->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$componente_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($componente->ExportAll && $componente->Export <> "") {
	$componente_list->lStopRec = $componente_list->lTotalRecs;
} else {
	$componente_list->lStopRec = $componente_list->lStartRec + $componente_list->lDisplayRecs - 1; // Set the last record to display
}
$componente_list->lRecCount = $componente_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $componente_list->lStartRec > 1)
		$rs->Move($componente_list->lStartRec - 1);
}

// Initialize aggregate
$componente->RowType = EW_ROWTYPE_AGGREGATEINIT;
$componente_list->RenderRow();
$componente_list->lRowCnt = 0;
while (($componente->CurrentAction == "gridadd" || !$rs->EOF) &&
	$componente_list->lRecCount < $componente_list->lStopRec) {
	$componente_list->lRecCount++;
	if (intval($componente_list->lRecCount) >= intval($componente_list->lStartRec)) {
		$componente_list->lRowCnt++;

	// Init row class and style
	$componente->CssClass = "";
	$componente->CssStyle = "";
	$componente->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($componente->CurrentAction == "gridadd") {
		$componente_list->LoadDefaultValues(); // Load default values
	} else {
		$componente_list->LoadRowValues($rs); // Load row values
	}
	$componente->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$componente_list->RenderRow();

	// Render list options
	$componente_list->RenderListOptions();
?>
	<tr<?php echo $componente->RowAttributes() ?>>
<?php

// Render list options (body, left)
$componente_list->ListOptions->Render("body", "left");
?>
	<?php if ($componente->cmp_cod->Visible) { // cmp_cod ?>
		<td<?php echo $componente->cmp_cod->CellAttributes() ?>>
<div<?php echo $componente->cmp_cod->ViewAttributes() ?>><?php echo $componente->cmp_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($componente->cmp_nom->Visible) { // cmp_nom ?>
		<td<?php echo $componente->cmp_nom->CellAttributes() ?>>
<div<?php echo $componente->cmp_nom->ViewAttributes() ?>><?php echo $componente->cmp_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($componente->cmp_obs->Visible) { // cmp_obs ?>
		<td<?php echo $componente->cmp_obs->CellAttributes() ?>>
<div<?php echo $componente->cmp_obs->ViewAttributes() ?>><?php echo $componente->cmp_obs->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($componente->cmp_fin->Visible) { // cmp_fin ?>
		<td<?php echo $componente->cmp_fin->CellAttributes() ?>>
<div<?php echo $componente->cmp_fin->ViewAttributes() ?>><?php echo $componente->cmp_fin->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($componente->cmp_ffi->Visible) { // cmp_ffi ?>
		<td<?php echo $componente->cmp_ffi->CellAttributes() ?>>
<div<?php echo $componente->cmp_ffi->ViewAttributes() ?>><?php echo $componente->cmp_ffi->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$componente_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($componente->CurrentAction <> "gridadd")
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
<?php if ($componente->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($componente->CurrentAction <> "gridadd" && $componente->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($componente_list->Pager)) $componente_list->Pager = new cPrevNextPager($componente_list->lStartRec, $componente_list->lDisplayRecs, $componente_list->lTotalRecs) ?>
<?php if ($componente_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($componente_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $componente_list->PageUrl() ?>start=<?php echo $componente_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($componente_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $componente_list->PageUrl() ?>start=<?php echo $componente_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $componente_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($componente_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $componente_list->PageUrl() ?>start=<?php echo $componente_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($componente_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $componente_list->PageUrl() ?>start=<?php echo $componente_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $componente_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $componente_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $componente_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $componente_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($componente_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($componente_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="componente">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($componente_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($componente_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($componente_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($componente->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($componente_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $componente_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($componente->Export == "" && $componente->CurrentAction == "") { ?>
<?php } ?>
<?php if ($componente->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$componente_list->Page_Terminate();
?>
<?php

//
// Page class
//
class ccomponente_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'componente';

	// Page object name
	var $PageObjName = 'componente_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $componente;
		if ($componente->UseTokenInUrl) $PageUrl .= "t=" . $componente->TableVar . "&"; // Add page token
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
		global $objForm, $componente;
		if ($componente->UseTokenInUrl) {
			if ($objForm)
				return ($componente->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($componente->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccomponente_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (componente)
		$GLOBALS["componente"] = new ccomponente();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["componente"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "componentedelete.php";
		$this->MultiUpdateUrl = "componenteupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'componente', TRUE);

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
		global $componente;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$componente->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$componente->Export = $_POST["exporttype"];
		} else {
			$componente->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $componente->Export; // Get export parameter, used in header
		$gsExportFile = $componente->TableVar; // Get export file, used in header
		if ($componente->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($componente->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $componente;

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
			$componente->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($componente->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $componente->getRecordsPerPage(); // Restore from Session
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
		$componente->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$componente->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$componente->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $componente->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$componente->setSessionWhere($sFilter);
		$componente->CurrentFilter = "";

		// Export data only
		if (in_array($componente->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($componente->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $componente;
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
			$componente->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$componente->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $componente;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $componente->cmp_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $componente->cmp_obs, $Keyword);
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
		global $Security, $componente;
		$sSearchStr = "";
		$sSearchKeyword = $componente->BasicSearchKeyword;
		$sSearchType = $componente->BasicSearchType;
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
			$componente->setSessionBasicSearchKeyword($sSearchKeyword);
			$componente->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $componente;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$componente->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $componente;
		$componente->setSessionBasicSearchKeyword("");
		$componente->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $componente;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$componente->BasicSearchKeyword = $componente->getSessionBasicSearchKeyword();
			$componente->BasicSearchType = $componente->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $componente;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$componente->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$componente->CurrentOrderType = @$_GET["ordertype"];
			$componente->UpdateSort($componente->cmp_cod); // cmp_cod
			$componente->UpdateSort($componente->cmp_nom); // cmp_nom
			$componente->UpdateSort($componente->cmp_obs); // cmp_obs
			$componente->UpdateSort($componente->cmp_fin); // cmp_fin
			$componente->UpdateSort($componente->cmp_ffi); // cmp_ffi
			$componente->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $componente;
		$sOrderBy = $componente->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($componente->SqlOrderBy() <> "") {
				$sOrderBy = $componente->SqlOrderBy();
				$componente->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $componente;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$componente->setSessionOrderBy($sOrderBy);
				$componente->cmp_cod->setSort("");
				$componente->cmp_nom->setSort("");
				$componente->cmp_obs->setSort("");
				$componente->cmp_fin->setSort("");
				$componente->cmp_ffi->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$componente->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $componente;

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
		if ($componente->Export <> "" ||
			$componente->CurrentAction == "gridadd" ||
			$componente->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $componente;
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
		global $Security, $Language, $componente;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $componente;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$componente->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$componente->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $componente->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$componente->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$componente->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$componente->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $componente;
		$componente->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$componente->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $componente;

		// Call Recordset Selecting event
		$componente->Recordset_Selecting($componente->CurrentFilter);

		// Load List page SQL
		$sSql = $componente->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$componente->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $componente;
		$sFilter = $componente->KeyFilter();

		// Call Row Selecting event
		$componente->Row_Selecting($sFilter);

		// Load SQL based on filter
		$componente->CurrentFilter = $sFilter;
		$sSql = $componente->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$componente->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $componente;
		$componente->cmp_cod->setDbValue($rs->fields('cmp_cod'));
		$componente->cmp_nom->setDbValue($rs->fields('cmp_nom'));
		$componente->cmp_obs->setDbValue($rs->fields('cmp_obs'));
		$componente->cmp_fin->setDbValue($rs->fields('cmp_fin'));
		$componente->cmp_ffi->setDbValue($rs->fields('cmp_ffi'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $componente;

		// Initialize URLs
		$this->ViewUrl = $componente->ViewUrl();
		$this->EditUrl = $componente->EditUrl();
		$this->InlineEditUrl = $componente->InlineEditUrl();
		$this->CopyUrl = $componente->CopyUrl();
		$this->InlineCopyUrl = $componente->InlineCopyUrl();
		$this->DeleteUrl = $componente->DeleteUrl();

		// Call Row_Rendering event
		$componente->Row_Rendering();

		// Common render codes for all row types
		// cmp_cod

		$componente->cmp_cod->CellCssStyle = ""; $componente->cmp_cod->CellCssClass = "";
		$componente->cmp_cod->CellAttrs = array(); $componente->cmp_cod->ViewAttrs = array(); $componente->cmp_cod->EditAttrs = array();

		// cmp_nom
		$componente->cmp_nom->CellCssStyle = ""; $componente->cmp_nom->CellCssClass = "";
		$componente->cmp_nom->CellAttrs = array(); $componente->cmp_nom->ViewAttrs = array(); $componente->cmp_nom->EditAttrs = array();

		// cmp_obs
		$componente->cmp_obs->CellCssStyle = ""; $componente->cmp_obs->CellCssClass = "";
		$componente->cmp_obs->CellAttrs = array(); $componente->cmp_obs->ViewAttrs = array(); $componente->cmp_obs->EditAttrs = array();

		// cmp_fin
		$componente->cmp_fin->CellCssStyle = ""; $componente->cmp_fin->CellCssClass = "";
		$componente->cmp_fin->CellAttrs = array(); $componente->cmp_fin->ViewAttrs = array(); $componente->cmp_fin->EditAttrs = array();

		// cmp_ffi
		$componente->cmp_ffi->CellCssStyle = ""; $componente->cmp_ffi->CellCssClass = "";
		$componente->cmp_ffi->CellAttrs = array(); $componente->cmp_ffi->ViewAttrs = array(); $componente->cmp_ffi->EditAttrs = array();
		if ($componente->RowType == EW_ROWTYPE_VIEW) { // View row

			// cmp_cod
			$componente->cmp_cod->ViewValue = $componente->cmp_cod->CurrentValue;
			$componente->cmp_cod->CssStyle = "";
			$componente->cmp_cod->CssClass = "";
			$componente->cmp_cod->ViewCustomAttributes = "";

			// cmp_nom
			$componente->cmp_nom->ViewValue = $componente->cmp_nom->CurrentValue;
			$componente->cmp_nom->CssStyle = "";
			$componente->cmp_nom->CssClass = "";
			$componente->cmp_nom->ViewCustomAttributes = "";

			// cmp_obs
			$componente->cmp_obs->ViewValue = $componente->cmp_obs->CurrentValue;
			$componente->cmp_obs->CssStyle = "";
			$componente->cmp_obs->CssClass = "";
			$componente->cmp_obs->ViewCustomAttributes = "";

			// cmp_fin
			$componente->cmp_fin->ViewValue = $componente->cmp_fin->CurrentValue;
			$componente->cmp_fin->ViewValue = ew_FormatDateTime($componente->cmp_fin->ViewValue, 5);
			$componente->cmp_fin->CssStyle = "";
			$componente->cmp_fin->CssClass = "";
			$componente->cmp_fin->ViewCustomAttributes = "";

			// cmp_ffi
			$componente->cmp_ffi->ViewValue = $componente->cmp_ffi->CurrentValue;
			$componente->cmp_ffi->ViewValue = ew_FormatDateTime($componente->cmp_ffi->ViewValue, 5);
			$componente->cmp_ffi->CssStyle = "";
			$componente->cmp_ffi->CssClass = "";
			$componente->cmp_ffi->ViewCustomAttributes = "";

			// cmp_cod
			$componente->cmp_cod->HrefValue = "";
			$componente->cmp_cod->TooltipValue = "";

			// cmp_nom
			$componente->cmp_nom->HrefValue = "";
			$componente->cmp_nom->TooltipValue = "";

			// cmp_obs
			$componente->cmp_obs->HrefValue = "";
			$componente->cmp_obs->TooltipValue = "";

			// cmp_fin
			$componente->cmp_fin->HrefValue = "";
			$componente->cmp_fin->TooltipValue = "";

			// cmp_ffi
			$componente->cmp_ffi->HrefValue = "";
			$componente->cmp_ffi->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($componente->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$componente->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $componente;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $componente->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($componente->ExportAll) {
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
		if ($componente->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($componente, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($componente->cmp_cod);
				$ExportDoc->ExportCaption($componente->cmp_nom);
				$ExportDoc->ExportCaption($componente->cmp_obs);
				$ExportDoc->ExportCaption($componente->cmp_fin);
				$ExportDoc->ExportCaption($componente->cmp_ffi);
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
				$componente->CssClass = "";
				$componente->CssStyle = "";
				$componente->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($componente->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('cmp_cod', $componente->cmp_cod->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_nom', $componente->cmp_nom->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_obs', $componente->cmp_obs->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_fin', $componente->cmp_fin->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_ffi', $componente->cmp_ffi->ExportValue($componente->Export, $componente->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($componente->cmp_cod);
					$ExportDoc->ExportField($componente->cmp_nom);
					$ExportDoc->ExportField($componente->cmp_obs);
					$ExportDoc->ExportField($componente->cmp_fin);
					$ExportDoc->ExportField($componente->cmp_ffi);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($componente->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($componente->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($componente->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($componente->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($componente->ExportReturnUrl());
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
