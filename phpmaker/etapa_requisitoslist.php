<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "etapa_requisitosinfo.php" ?>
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
$etapa_requisitos_list = new cetapa_requisitos_list();
$Page =& $etapa_requisitos_list;

// Page init
$etapa_requisitos_list->Page_Init();

// Page main
$etapa_requisitos_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($etapa_requisitos->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var etapa_requisitos_list = new ew_Page("etapa_requisitos_list");

// page properties
etapa_requisitos_list.PageID = "list"; // page ID
etapa_requisitos_list.FormID = "fetapa_requisitoslist"; // form ID
var EW_PAGE_ID = etapa_requisitos_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
etapa_requisitos_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
etapa_requisitos_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
etapa_requisitos_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($etapa_requisitos->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$etapa_requisitos_list->lTotalRecs = $etapa_requisitos->SelectRecordCount();
	} else {
		if ($rs = $etapa_requisitos_list->LoadRecordset())
			$etapa_requisitos_list->lTotalRecs = $rs->RecordCount();
	}
	$etapa_requisitos_list->lStartRec = 1;
	if ($etapa_requisitos_list->lDisplayRecs <= 0 || ($etapa_requisitos->Export <> "" && $etapa_requisitos->ExportAll)) // Display all records
		$etapa_requisitos_list->lDisplayRecs = $etapa_requisitos_list->lTotalRecs;
	if (!($etapa_requisitos->Export <> "" && $etapa_requisitos->ExportAll))
		$etapa_requisitos_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $etapa_requisitos_list->LoadRecordset($etapa_requisitos_list->lStartRec-1, $etapa_requisitos_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $etapa_requisitos->TableCaption() ?>
<?php if ($etapa_requisitos->Export == "" && $etapa_requisitos->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $etapa_requisitos_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($etapa_requisitos->Export == "" && $etapa_requisitos->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(etapa_requisitos_list);" style="text-decoration: none;"><img id="etapa_requisitos_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="etapa_requisitos_list_SearchPanel">
<form name="fetapa_requisitoslistsrch" id="fetapa_requisitoslistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="etapa_requisitos">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($etapa_requisitos->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $etapa_requisitos_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($etapa_requisitos->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($etapa_requisitos->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($etapa_requisitos->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$etapa_requisitos_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fetapa_requisitoslist" id="fetapa_requisitoslist" class="ewForm" action="" method="post">
<div id="gmp_etapa_requisitos" class="ewGridMiddlePanel">
<?php if ($etapa_requisitos_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $etapa_requisitos->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$etapa_requisitos_list->RenderListOptions();

// Render list options (header, left)
$etapa_requisitos_list->ListOptions->Render("header", "left");
?>
<?php if ($etapa_requisitos->etr_cod->Visible) { // etr_cod ?>
	<?php if ($etapa_requisitos->SortUrl($etapa_requisitos->etr_cod) == "") { ?>
		<td><?php echo $etapa_requisitos->etr_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $etapa_requisitos->SortUrl($etapa_requisitos->etr_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $etapa_requisitos->etr_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($etapa_requisitos->etr_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($etapa_requisitos->etr_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($etapa_requisitos->etr_pet_cod->Visible) { // etr_pet_cod ?>
	<?php if ($etapa_requisitos->SortUrl($etapa_requisitos->etr_pet_cod) == "") { ?>
		<td><?php echo $etapa_requisitos->etr_pet_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $etapa_requisitos->SortUrl($etapa_requisitos->etr_pet_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $etapa_requisitos->etr_pet_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($etapa_requisitos->etr_pet_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($etapa_requisitos->etr_pet_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($etapa_requisitos->etr_nom->Visible) { // etr_nom ?>
	<?php if ($etapa_requisitos->SortUrl($etapa_requisitos->etr_nom) == "") { ?>
		<td><?php echo $etapa_requisitos->etr_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $etapa_requisitos->SortUrl($etapa_requisitos->etr_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $etapa_requisitos->etr_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($etapa_requisitos->etr_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($etapa_requisitos->etr_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$etapa_requisitos_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($etapa_requisitos->ExportAll && $etapa_requisitos->Export <> "") {
	$etapa_requisitos_list->lStopRec = $etapa_requisitos_list->lTotalRecs;
} else {
	$etapa_requisitos_list->lStopRec = $etapa_requisitos_list->lStartRec + $etapa_requisitos_list->lDisplayRecs - 1; // Set the last record to display
}
$etapa_requisitos_list->lRecCount = $etapa_requisitos_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $etapa_requisitos_list->lStartRec > 1)
		$rs->Move($etapa_requisitos_list->lStartRec - 1);
}

// Initialize aggregate
$etapa_requisitos->RowType = EW_ROWTYPE_AGGREGATEINIT;
$etapa_requisitos_list->RenderRow();
$etapa_requisitos_list->lRowCnt = 0;
while (($etapa_requisitos->CurrentAction == "gridadd" || !$rs->EOF) &&
	$etapa_requisitos_list->lRecCount < $etapa_requisitos_list->lStopRec) {
	$etapa_requisitos_list->lRecCount++;
	if (intval($etapa_requisitos_list->lRecCount) >= intval($etapa_requisitos_list->lStartRec)) {
		$etapa_requisitos_list->lRowCnt++;

	// Init row class and style
	$etapa_requisitos->CssClass = "";
	$etapa_requisitos->CssStyle = "";
	$etapa_requisitos->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($etapa_requisitos->CurrentAction == "gridadd") {
		$etapa_requisitos_list->LoadDefaultValues(); // Load default values
	} else {
		$etapa_requisitos_list->LoadRowValues($rs); // Load row values
	}
	$etapa_requisitos->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$etapa_requisitos_list->RenderRow();

	// Render list options
	$etapa_requisitos_list->RenderListOptions();
?>
	<tr<?php echo $etapa_requisitos->RowAttributes() ?>>
<?php

// Render list options (body, left)
$etapa_requisitos_list->ListOptions->Render("body", "left");
?>
	<?php if ($etapa_requisitos->etr_cod->Visible) { // etr_cod ?>
		<td<?php echo $etapa_requisitos->etr_cod->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_cod->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($etapa_requisitos->etr_pet_cod->Visible) { // etr_pet_cod ?>
		<td<?php echo $etapa_requisitos->etr_pet_cod->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_pet_cod->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_pet_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($etapa_requisitos->etr_nom->Visible) { // etr_nom ?>
		<td<?php echo $etapa_requisitos->etr_nom->CellAttributes() ?>>
<div<?php echo $etapa_requisitos->etr_nom->ViewAttributes() ?>><?php echo $etapa_requisitos->etr_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$etapa_requisitos_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($etapa_requisitos->CurrentAction <> "gridadd")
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
<?php if ($etapa_requisitos->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($etapa_requisitos->CurrentAction <> "gridadd" && $etapa_requisitos->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($etapa_requisitos_list->Pager)) $etapa_requisitos_list->Pager = new cPrevNextPager($etapa_requisitos_list->lStartRec, $etapa_requisitos_list->lDisplayRecs, $etapa_requisitos_list->lTotalRecs) ?>
<?php if ($etapa_requisitos_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($etapa_requisitos_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $etapa_requisitos_list->PageUrl() ?>start=<?php echo $etapa_requisitos_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($etapa_requisitos_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $etapa_requisitos_list->PageUrl() ?>start=<?php echo $etapa_requisitos_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $etapa_requisitos_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($etapa_requisitos_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $etapa_requisitos_list->PageUrl() ?>start=<?php echo $etapa_requisitos_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($etapa_requisitos_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $etapa_requisitos_list->PageUrl() ?>start=<?php echo $etapa_requisitos_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $etapa_requisitos_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $etapa_requisitos_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $etapa_requisitos_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $etapa_requisitos_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($etapa_requisitos_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($etapa_requisitos_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="etapa_requisitos">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($etapa_requisitos_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($etapa_requisitos_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($etapa_requisitos_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($etapa_requisitos->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($etapa_requisitos_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $etapa_requisitos_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($etapa_requisitos->Export == "" && $etapa_requisitos->CurrentAction == "") { ?>
<?php } ?>
<?php if ($etapa_requisitos->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$etapa_requisitos_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cetapa_requisitos_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'etapa_requisitos';

	// Page object name
	var $PageObjName = 'etapa_requisitos_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) $PageUrl .= "t=" . $etapa_requisitos->TableVar . "&"; // Add page token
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
		global $objForm, $etapa_requisitos;
		if ($etapa_requisitos->UseTokenInUrl) {
			if ($objForm)
				return ($etapa_requisitos->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($etapa_requisitos->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cetapa_requisitos_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (etapa_requisitos)
		$GLOBALS["etapa_requisitos"] = new cetapa_requisitos();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["etapa_requisitos"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "etapa_requisitosdelete.php";
		$this->MultiUpdateUrl = "etapa_requisitosupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'etapa_requisitos', TRUE);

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
		global $etapa_requisitos;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$etapa_requisitos->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$etapa_requisitos->Export = $_POST["exporttype"];
		} else {
			$etapa_requisitos->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $etapa_requisitos->Export; // Get export parameter, used in header
		$gsExportFile = $etapa_requisitos->TableVar; // Get export file, used in header
		if ($etapa_requisitos->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($etapa_requisitos->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $etapa_requisitos;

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
			$etapa_requisitos->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($etapa_requisitos->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $etapa_requisitos->getRecordsPerPage(); // Restore from Session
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
		$etapa_requisitos->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$etapa_requisitos->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$etapa_requisitos->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $etapa_requisitos->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$etapa_requisitos->setSessionWhere($sFilter);
		$etapa_requisitos->CurrentFilter = "";

		// Export data only
		if (in_array($etapa_requisitos->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($etapa_requisitos->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $etapa_requisitos;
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
			$etapa_requisitos->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $etapa_requisitos;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $etapa_requisitos->etr_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $etapa_requisitos->etr_obs, $Keyword);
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
		global $Security, $etapa_requisitos;
		$sSearchStr = "";
		$sSearchKeyword = $etapa_requisitos->BasicSearchKeyword;
		$sSearchType = $etapa_requisitos->BasicSearchType;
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
			$etapa_requisitos->setSessionBasicSearchKeyword($sSearchKeyword);
			$etapa_requisitos->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $etapa_requisitos;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$etapa_requisitos->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $etapa_requisitos;
		$etapa_requisitos->setSessionBasicSearchKeyword("");
		$etapa_requisitos->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $etapa_requisitos;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$etapa_requisitos->BasicSearchKeyword = $etapa_requisitos->getSessionBasicSearchKeyword();
			$etapa_requisitos->BasicSearchType = $etapa_requisitos->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $etapa_requisitos;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$etapa_requisitos->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$etapa_requisitos->CurrentOrderType = @$_GET["ordertype"];
			$etapa_requisitos->UpdateSort($etapa_requisitos->etr_cod); // etr_cod
			$etapa_requisitos->UpdateSort($etapa_requisitos->etr_pet_cod); // etr_pet_cod
			$etapa_requisitos->UpdateSort($etapa_requisitos->etr_nom); // etr_nom
			$etapa_requisitos->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $etapa_requisitos;
		$sOrderBy = $etapa_requisitos->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($etapa_requisitos->SqlOrderBy() <> "") {
				$sOrderBy = $etapa_requisitos->SqlOrderBy();
				$etapa_requisitos->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $etapa_requisitos;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$etapa_requisitos->setSessionOrderBy($sOrderBy);
				$etapa_requisitos->etr_cod->setSort("");
				$etapa_requisitos->etr_pet_cod->setSort("");
				$etapa_requisitos->etr_nom->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $etapa_requisitos;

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
		if ($etapa_requisitos->Export <> "" ||
			$etapa_requisitos->CurrentAction == "gridadd" ||
			$etapa_requisitos->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $etapa_requisitos;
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
		global $Security, $Language, $etapa_requisitos;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $etapa_requisitos;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$etapa_requisitos->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$etapa_requisitos->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $etapa_requisitos->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$etapa_requisitos->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $etapa_requisitos;
		$etapa_requisitos->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$etapa_requisitos->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $etapa_requisitos;

		// Call Recordset Selecting event
		$etapa_requisitos->Recordset_Selecting($etapa_requisitos->CurrentFilter);

		// Load List page SQL
		$sSql = $etapa_requisitos->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$etapa_requisitos->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $etapa_requisitos;
		$sFilter = $etapa_requisitos->KeyFilter();

		// Call Row Selecting event
		$etapa_requisitos->Row_Selecting($sFilter);

		// Load SQL based on filter
		$etapa_requisitos->CurrentFilter = $sFilter;
		$sSql = $etapa_requisitos->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$etapa_requisitos->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $etapa_requisitos;
		$etapa_requisitos->etr_cod->setDbValue($rs->fields('etr_cod'));
		$etapa_requisitos->etr_pet_cod->setDbValue($rs->fields('etr_pet_cod'));
		$etapa_requisitos->etr_nom->setDbValue($rs->fields('etr_nom'));
		$etapa_requisitos->etr_obs->setDbValue($rs->fields('etr_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $etapa_requisitos;

		// Initialize URLs
		$this->ViewUrl = $etapa_requisitos->ViewUrl();
		$this->EditUrl = $etapa_requisitos->EditUrl();
		$this->InlineEditUrl = $etapa_requisitos->InlineEditUrl();
		$this->CopyUrl = $etapa_requisitos->CopyUrl();
		$this->InlineCopyUrl = $etapa_requisitos->InlineCopyUrl();
		$this->DeleteUrl = $etapa_requisitos->DeleteUrl();

		// Call Row_Rendering event
		$etapa_requisitos->Row_Rendering();

		// Common render codes for all row types
		// etr_cod

		$etapa_requisitos->etr_cod->CellCssStyle = ""; $etapa_requisitos->etr_cod->CellCssClass = "";
		$etapa_requisitos->etr_cod->CellAttrs = array(); $etapa_requisitos->etr_cod->ViewAttrs = array(); $etapa_requisitos->etr_cod->EditAttrs = array();

		// etr_pet_cod
		$etapa_requisitos->etr_pet_cod->CellCssStyle = ""; $etapa_requisitos->etr_pet_cod->CellCssClass = "";
		$etapa_requisitos->etr_pet_cod->CellAttrs = array(); $etapa_requisitos->etr_pet_cod->ViewAttrs = array(); $etapa_requisitos->etr_pet_cod->EditAttrs = array();

		// etr_nom
		$etapa_requisitos->etr_nom->CellCssStyle = ""; $etapa_requisitos->etr_nom->CellCssClass = "";
		$etapa_requisitos->etr_nom->CellAttrs = array(); $etapa_requisitos->etr_nom->ViewAttrs = array(); $etapa_requisitos->etr_nom->EditAttrs = array();
		if ($etapa_requisitos->RowType == EW_ROWTYPE_VIEW) { // View row

			// etr_cod
			$etapa_requisitos->etr_cod->ViewValue = $etapa_requisitos->etr_cod->CurrentValue;
			$etapa_requisitos->etr_cod->CssStyle = "";
			$etapa_requisitos->etr_cod->CssClass = "";
			$etapa_requisitos->etr_cod->ViewCustomAttributes = "";

			// etr_pet_cod
			if (strval($etapa_requisitos->etr_pet_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pet_cod` = " . ew_AdjustSql($etapa_requisitos->etr_pet_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pet_nom` FROM `proceso_etapa`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$etapa_requisitos->etr_pet_cod->ViewValue = $rswrk->fields('pet_nom');
					$rswrk->Close();
				} else {
					$etapa_requisitos->etr_pet_cod->ViewValue = $etapa_requisitos->etr_pet_cod->CurrentValue;
				}
			} else {
				$etapa_requisitos->etr_pet_cod->ViewValue = NULL;
			}
			$etapa_requisitos->etr_pet_cod->CssStyle = "";
			$etapa_requisitos->etr_pet_cod->CssClass = "";
			$etapa_requisitos->etr_pet_cod->ViewCustomAttributes = "";

			// etr_nom
			$etapa_requisitos->etr_nom->ViewValue = $etapa_requisitos->etr_nom->CurrentValue;
			$etapa_requisitos->etr_nom->CssStyle = "";
			$etapa_requisitos->etr_nom->CssClass = "";
			$etapa_requisitos->etr_nom->ViewCustomAttributes = "";

			// etr_cod
			$etapa_requisitos->etr_cod->HrefValue = "";
			$etapa_requisitos->etr_cod->TooltipValue = "";

			// etr_pet_cod
			$etapa_requisitos->etr_pet_cod->HrefValue = "";
			$etapa_requisitos->etr_pet_cod->TooltipValue = "";

			// etr_nom
			$etapa_requisitos->etr_nom->HrefValue = "";
			$etapa_requisitos->etr_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($etapa_requisitos->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$etapa_requisitos->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $etapa_requisitos;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $etapa_requisitos->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($etapa_requisitos->ExportAll) {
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
		if ($etapa_requisitos->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($etapa_requisitos, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($etapa_requisitos->etr_cod);
				$ExportDoc->ExportCaption($etapa_requisitos->etr_pet_cod);
				$ExportDoc->ExportCaption($etapa_requisitos->etr_nom);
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
				$etapa_requisitos->CssClass = "";
				$etapa_requisitos->CssStyle = "";
				$etapa_requisitos->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($etapa_requisitos->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('etr_cod', $etapa_requisitos->etr_cod->ExportValue($etapa_requisitos->Export, $etapa_requisitos->ExportOriginalValue));
					$XmlDoc->AddField('etr_pet_cod', $etapa_requisitos->etr_pet_cod->ExportValue($etapa_requisitos->Export, $etapa_requisitos->ExportOriginalValue));
					$XmlDoc->AddField('etr_nom', $etapa_requisitos->etr_nom->ExportValue($etapa_requisitos->Export, $etapa_requisitos->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($etapa_requisitos->etr_cod);
					$ExportDoc->ExportField($etapa_requisitos->etr_pet_cod);
					$ExportDoc->ExportField($etapa_requisitos->etr_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($etapa_requisitos->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($etapa_requisitos->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($etapa_requisitos->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($etapa_requisitos->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($etapa_requisitos->ExportReturnUrl());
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
