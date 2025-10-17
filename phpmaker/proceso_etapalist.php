<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proceso_etapainfo.php" ?>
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
$proceso_etapa_list = new cproceso_etapa_list();
$Page =& $proceso_etapa_list;

// Page init
$proceso_etapa_list->Page_Init();

// Page main
$proceso_etapa_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($proceso_etapa->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var proceso_etapa_list = new ew_Page("proceso_etapa_list");

// page properties
proceso_etapa_list.PageID = "list"; // page ID
proceso_etapa_list.FormID = "fproceso_etapalist"; // form ID
var EW_PAGE_ID = proceso_etapa_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
proceso_etapa_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proceso_etapa_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proceso_etapa_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($proceso_etapa->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$proceso_etapa_list->lTotalRecs = $proceso_etapa->SelectRecordCount();
	} else {
		if ($rs = $proceso_etapa_list->LoadRecordset())
			$proceso_etapa_list->lTotalRecs = $rs->RecordCount();
	}
	$proceso_etapa_list->lStartRec = 1;
	if ($proceso_etapa_list->lDisplayRecs <= 0 || ($proceso_etapa->Export <> "" && $proceso_etapa->ExportAll)) // Display all records
		$proceso_etapa_list->lDisplayRecs = $proceso_etapa_list->lTotalRecs;
	if (!($proceso_etapa->Export <> "" && $proceso_etapa->ExportAll))
		$proceso_etapa_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $proceso_etapa_list->LoadRecordset($proceso_etapa_list->lStartRec-1, $proceso_etapa_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proceso_etapa->TableCaption() ?>
<?php if ($proceso_etapa->Export == "" && $proceso_etapa->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($proceso_etapa->Export == "" && $proceso_etapa->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(proceso_etapa_list);" style="text-decoration: none;"><img id="proceso_etapa_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="proceso_etapa_list_SearchPanel">
<form name="fproceso_etapalistsrch" id="fproceso_etapalistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="proceso_etapa">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($proceso_etapa->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $proceso_etapa_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($proceso_etapa->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($proceso_etapa->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($proceso_etapa->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proceso_etapa_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fproceso_etapalist" id="fproceso_etapalist" class="ewForm" action="" method="post">
<div id="gmp_proceso_etapa" class="ewGridMiddlePanel">
<?php if ($proceso_etapa_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $proceso_etapa->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$proceso_etapa_list->RenderListOptions();

// Render list options (header, left)
$proceso_etapa_list->ListOptions->Render("header", "left");
?>
<?php if ($proceso_etapa->pet_cod->Visible) { // pet_cod ?>
	<?php if ($proceso_etapa->SortUrl($proceso_etapa->pet_cod) == "") { ?>
		<td><?php echo $proceso_etapa->pet_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proceso_etapa->SortUrl($proceso_etapa->pet_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proceso_etapa->pet_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($proceso_etapa->pet_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proceso_etapa->pet_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($proceso_etapa->pet_prt_cod->Visible) { // pet_prt_cod ?>
	<?php if ($proceso_etapa->SortUrl($proceso_etapa->pet_prt_cod) == "") { ?>
		<td><?php echo $proceso_etapa->pet_prt_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proceso_etapa->SortUrl($proceso_etapa->pet_prt_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proceso_etapa->pet_prt_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($proceso_etapa->pet_prt_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proceso_etapa->pet_prt_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($proceso_etapa->pet_nom->Visible) { // pet_nom ?>
	<?php if ($proceso_etapa->SortUrl($proceso_etapa->pet_nom) == "") { ?>
		<td><?php echo $proceso_etapa->pet_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proceso_etapa->SortUrl($proceso_etapa->pet_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proceso_etapa->pet_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($proceso_etapa->pet_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proceso_etapa->pet_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($proceso_etapa->pet_ndd->Visible) { // pet_ndd ?>
	<?php if ($proceso_etapa->SortUrl($proceso_etapa->pet_ndd) == "") { ?>
		<td><?php echo $proceso_etapa->pet_ndd->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proceso_etapa->SortUrl($proceso_etapa->pet_ndd) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proceso_etapa->pet_ndd->FldCaption() ?></td><td style="width: 10px;"><?php if ($proceso_etapa->pet_ndd->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proceso_etapa->pet_ndd->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($proceso_etapa->pet_ord->Visible) { // pet_ord ?>
	<?php if ($proceso_etapa->SortUrl($proceso_etapa->pet_ord) == "") { ?>
		<td><?php echo $proceso_etapa->pet_ord->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $proceso_etapa->SortUrl($proceso_etapa->pet_ord) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $proceso_etapa->pet_ord->FldCaption() ?></td><td style="width: 10px;"><?php if ($proceso_etapa->pet_ord->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($proceso_etapa->pet_ord->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$proceso_etapa_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($proceso_etapa->ExportAll && $proceso_etapa->Export <> "") {
	$proceso_etapa_list->lStopRec = $proceso_etapa_list->lTotalRecs;
} else {
	$proceso_etapa_list->lStopRec = $proceso_etapa_list->lStartRec + $proceso_etapa_list->lDisplayRecs - 1; // Set the last record to display
}
$proceso_etapa_list->lRecCount = $proceso_etapa_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $proceso_etapa_list->lStartRec > 1)
		$rs->Move($proceso_etapa_list->lStartRec - 1);
}

// Initialize aggregate
$proceso_etapa->RowType = EW_ROWTYPE_AGGREGATEINIT;
$proceso_etapa_list->RenderRow();
$proceso_etapa_list->lRowCnt = 0;
while (($proceso_etapa->CurrentAction == "gridadd" || !$rs->EOF) &&
	$proceso_etapa_list->lRecCount < $proceso_etapa_list->lStopRec) {
	$proceso_etapa_list->lRecCount++;
	if (intval($proceso_etapa_list->lRecCount) >= intval($proceso_etapa_list->lStartRec)) {
		$proceso_etapa_list->lRowCnt++;

	// Init row class and style
	$proceso_etapa->CssClass = "";
	$proceso_etapa->CssStyle = "";
	$proceso_etapa->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($proceso_etapa->CurrentAction == "gridadd") {
		$proceso_etapa_list->LoadDefaultValues(); // Load default values
	} else {
		$proceso_etapa_list->LoadRowValues($rs); // Load row values
	}
	$proceso_etapa->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$proceso_etapa_list->RenderRow();

	// Render list options
	$proceso_etapa_list->RenderListOptions();
?>
	<tr<?php echo $proceso_etapa->RowAttributes() ?>>
<?php

// Render list options (body, left)
$proceso_etapa_list->ListOptions->Render("body", "left");
?>
	<?php if ($proceso_etapa->pet_cod->Visible) { // pet_cod ?>
		<td<?php echo $proceso_etapa->pet_cod->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_cod->ViewAttributes() ?>><?php echo $proceso_etapa->pet_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($proceso_etapa->pet_prt_cod->Visible) { // pet_prt_cod ?>
		<td<?php echo $proceso_etapa->pet_prt_cod->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_prt_cod->ViewAttributes() ?>><?php echo $proceso_etapa->pet_prt_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($proceso_etapa->pet_nom->Visible) { // pet_nom ?>
		<td<?php echo $proceso_etapa->pet_nom->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_nom->ViewAttributes() ?>><?php echo $proceso_etapa->pet_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($proceso_etapa->pet_ndd->Visible) { // pet_ndd ?>
		<td<?php echo $proceso_etapa->pet_ndd->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_ndd->ViewAttributes() ?>><?php echo $proceso_etapa->pet_ndd->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($proceso_etapa->pet_ord->Visible) { // pet_ord ?>
		<td<?php echo $proceso_etapa->pet_ord->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_ord->ViewAttributes() ?>><?php echo $proceso_etapa->pet_ord->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$proceso_etapa_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($proceso_etapa->CurrentAction <> "gridadd")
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
<?php if ($proceso_etapa->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($proceso_etapa->CurrentAction <> "gridadd" && $proceso_etapa->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($proceso_etapa_list->Pager)) $proceso_etapa_list->Pager = new cPrevNextPager($proceso_etapa_list->lStartRec, $proceso_etapa_list->lDisplayRecs, $proceso_etapa_list->lTotalRecs) ?>
<?php if ($proceso_etapa_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($proceso_etapa_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_etapa_list->PageUrl() ?>start=<?php echo $proceso_etapa_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($proceso_etapa_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_etapa_list->PageUrl() ?>start=<?php echo $proceso_etapa_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $proceso_etapa_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($proceso_etapa_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_etapa_list->PageUrl() ?>start=<?php echo $proceso_etapa_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($proceso_etapa_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $proceso_etapa_list->PageUrl() ?>start=<?php echo $proceso_etapa_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $proceso_etapa_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $proceso_etapa_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $proceso_etapa_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $proceso_etapa_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($proceso_etapa_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($proceso_etapa_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="proceso_etapa">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($proceso_etapa_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($proceso_etapa_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($proceso_etapa_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($proceso_etapa->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($proceso_etapa_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $proceso_etapa_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($proceso_etapa->Export == "" && $proceso_etapa->CurrentAction == "") { ?>
<?php } ?>
<?php if ($proceso_etapa->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$proceso_etapa_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cproceso_etapa_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'proceso_etapa';

	// Page object name
	var $PageObjName = 'proceso_etapa_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proceso_etapa;
		if ($proceso_etapa->UseTokenInUrl) $PageUrl .= "t=" . $proceso_etapa->TableVar . "&"; // Add page token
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
		global $objForm, $proceso_etapa;
		if ($proceso_etapa->UseTokenInUrl) {
			if ($objForm)
				return ($proceso_etapa->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proceso_etapa->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproceso_etapa_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proceso_etapa)
		$GLOBALS["proceso_etapa"] = new cproceso_etapa();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["proceso_etapa"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "proceso_etapadelete.php";
		$this->MultiUpdateUrl = "proceso_etapaupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proceso_etapa', TRUE);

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
		global $proceso_etapa;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$proceso_etapa->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$proceso_etapa->Export = $_POST["exporttype"];
		} else {
			$proceso_etapa->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $proceso_etapa->Export; // Get export parameter, used in header
		$gsExportFile = $proceso_etapa->TableVar; // Get export file, used in header
		if ($proceso_etapa->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($proceso_etapa->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $proceso_etapa;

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
			$proceso_etapa->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($proceso_etapa->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $proceso_etapa->getRecordsPerPage(); // Restore from Session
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
		$proceso_etapa->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$proceso_etapa->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$proceso_etapa->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $proceso_etapa->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$proceso_etapa->setSessionWhere($sFilter);
		$proceso_etapa->CurrentFilter = "";

		// Export data only
		if (in_array($proceso_etapa->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($proceso_etapa->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $proceso_etapa;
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
			$proceso_etapa->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $proceso_etapa;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $proceso_etapa->pet_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $proceso_etapa->pet_obs, $Keyword);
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
		global $Security, $proceso_etapa;
		$sSearchStr = "";
		$sSearchKeyword = $proceso_etapa->BasicSearchKeyword;
		$sSearchType = $proceso_etapa->BasicSearchType;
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
			$proceso_etapa->setSessionBasicSearchKeyword($sSearchKeyword);
			$proceso_etapa->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $proceso_etapa;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$proceso_etapa->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $proceso_etapa;
		$proceso_etapa->setSessionBasicSearchKeyword("");
		$proceso_etapa->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $proceso_etapa;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$proceso_etapa->BasicSearchKeyword = $proceso_etapa->getSessionBasicSearchKeyword();
			$proceso_etapa->BasicSearchType = $proceso_etapa->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $proceso_etapa;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$proceso_etapa->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$proceso_etapa->CurrentOrderType = @$_GET["ordertype"];
			$proceso_etapa->UpdateSort($proceso_etapa->pet_cod); // pet_cod
			$proceso_etapa->UpdateSort($proceso_etapa->pet_prt_cod); // pet_prt_cod
			$proceso_etapa->UpdateSort($proceso_etapa->pet_nom); // pet_nom
			$proceso_etapa->UpdateSort($proceso_etapa->pet_ndd); // pet_ndd
			$proceso_etapa->UpdateSort($proceso_etapa->pet_ord); // pet_ord
			$proceso_etapa->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $proceso_etapa;
		$sOrderBy = $proceso_etapa->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($proceso_etapa->SqlOrderBy() <> "") {
				$sOrderBy = $proceso_etapa->SqlOrderBy();
				$proceso_etapa->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $proceso_etapa;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$proceso_etapa->setSessionOrderBy($sOrderBy);
				$proceso_etapa->pet_cod->setSort("");
				$proceso_etapa->pet_prt_cod->setSort("");
				$proceso_etapa->pet_nom->setSort("");
				$proceso_etapa->pet_ndd->setSort("");
				$proceso_etapa->pet_ord->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $proceso_etapa;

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
		if ($proceso_etapa->Export <> "" ||
			$proceso_etapa->CurrentAction == "gridadd" ||
			$proceso_etapa->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $proceso_etapa;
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
		global $Security, $Language, $proceso_etapa;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $proceso_etapa;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$proceso_etapa->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$proceso_etapa->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $proceso_etapa->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $proceso_etapa;
		$proceso_etapa->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$proceso_etapa->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $proceso_etapa;

		// Call Recordset Selecting event
		$proceso_etapa->Recordset_Selecting($proceso_etapa->CurrentFilter);

		// Load List page SQL
		$sSql = $proceso_etapa->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$proceso_etapa->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proceso_etapa;
		$sFilter = $proceso_etapa->KeyFilter();

		// Call Row Selecting event
		$proceso_etapa->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proceso_etapa->CurrentFilter = $sFilter;
		$sSql = $proceso_etapa->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proceso_etapa->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proceso_etapa;
		$proceso_etapa->pet_cod->setDbValue($rs->fields('pet_cod'));
		$proceso_etapa->pet_prt_cod->setDbValue($rs->fields('pet_prt_cod'));
		$proceso_etapa->pet_nom->setDbValue($rs->fields('pet_nom'));
		$proceso_etapa->pet_ndd->setDbValue($rs->fields('pet_ndd'));
		$proceso_etapa->pet_obs->setDbValue($rs->fields('pet_obs'));
		$proceso_etapa->pet_ord->setDbValue($rs->fields('pet_ord'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proceso_etapa;

		// Initialize URLs
		$this->ViewUrl = $proceso_etapa->ViewUrl();
		$this->EditUrl = $proceso_etapa->EditUrl();
		$this->InlineEditUrl = $proceso_etapa->InlineEditUrl();
		$this->CopyUrl = $proceso_etapa->CopyUrl();
		$this->InlineCopyUrl = $proceso_etapa->InlineCopyUrl();
		$this->DeleteUrl = $proceso_etapa->DeleteUrl();

		// Call Row_Rendering event
		$proceso_etapa->Row_Rendering();

		// Common render codes for all row types
		// pet_cod

		$proceso_etapa->pet_cod->CellCssStyle = ""; $proceso_etapa->pet_cod->CellCssClass = "";
		$proceso_etapa->pet_cod->CellAttrs = array(); $proceso_etapa->pet_cod->ViewAttrs = array(); $proceso_etapa->pet_cod->EditAttrs = array();

		// pet_prt_cod
		$proceso_etapa->pet_prt_cod->CellCssStyle = ""; $proceso_etapa->pet_prt_cod->CellCssClass = "";
		$proceso_etapa->pet_prt_cod->CellAttrs = array(); $proceso_etapa->pet_prt_cod->ViewAttrs = array(); $proceso_etapa->pet_prt_cod->EditAttrs = array();

		// pet_nom
		$proceso_etapa->pet_nom->CellCssStyle = ""; $proceso_etapa->pet_nom->CellCssClass = "";
		$proceso_etapa->pet_nom->CellAttrs = array(); $proceso_etapa->pet_nom->ViewAttrs = array(); $proceso_etapa->pet_nom->EditAttrs = array();

		// pet_ndd
		$proceso_etapa->pet_ndd->CellCssStyle = ""; $proceso_etapa->pet_ndd->CellCssClass = "";
		$proceso_etapa->pet_ndd->CellAttrs = array(); $proceso_etapa->pet_ndd->ViewAttrs = array(); $proceso_etapa->pet_ndd->EditAttrs = array();

		// pet_ord
		$proceso_etapa->pet_ord->CellCssStyle = ""; $proceso_etapa->pet_ord->CellCssClass = "";
		$proceso_etapa->pet_ord->CellAttrs = array(); $proceso_etapa->pet_ord->ViewAttrs = array(); $proceso_etapa->pet_ord->EditAttrs = array();
		if ($proceso_etapa->RowType == EW_ROWTYPE_VIEW) { // View row

			// pet_cod
			$proceso_etapa->pet_cod->ViewValue = $proceso_etapa->pet_cod->CurrentValue;
			$proceso_etapa->pet_cod->CssStyle = "";
			$proceso_etapa->pet_cod->CssClass = "";
			$proceso_etapa->pet_cod->ViewCustomAttributes = "";

			// pet_prt_cod
			if (strval($proceso_etapa->pet_prt_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prt_cod` = " . ew_AdjustSql($proceso_etapa->pet_prt_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `prt_nom` FROM `proceso_tipo`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$proceso_etapa->pet_prt_cod->ViewValue = $rswrk->fields('prt_nom');
					$rswrk->Close();
				} else {
					$proceso_etapa->pet_prt_cod->ViewValue = $proceso_etapa->pet_prt_cod->CurrentValue;
				}
			} else {
				$proceso_etapa->pet_prt_cod->ViewValue = NULL;
			}
			$proceso_etapa->pet_prt_cod->CssStyle = "";
			$proceso_etapa->pet_prt_cod->CssClass = "";
			$proceso_etapa->pet_prt_cod->ViewCustomAttributes = "";

			// pet_nom
			$proceso_etapa->pet_nom->ViewValue = $proceso_etapa->pet_nom->CurrentValue;
			$proceso_etapa->pet_nom->CssStyle = "";
			$proceso_etapa->pet_nom->CssClass = "";
			$proceso_etapa->pet_nom->ViewCustomAttributes = "";

			// pet_ndd
			$proceso_etapa->pet_ndd->ViewValue = $proceso_etapa->pet_ndd->CurrentValue;
			$proceso_etapa->pet_ndd->CssStyle = "";
			$proceso_etapa->pet_ndd->CssClass = "";
			$proceso_etapa->pet_ndd->ViewCustomAttributes = "";

			// pet_ord
			$proceso_etapa->pet_ord->ViewValue = $proceso_etapa->pet_ord->CurrentValue;
			$proceso_etapa->pet_ord->CssStyle = "";
			$proceso_etapa->pet_ord->CssClass = "";
			$proceso_etapa->pet_ord->ViewCustomAttributes = "";

			// pet_cod
			$proceso_etapa->pet_cod->HrefValue = "";
			$proceso_etapa->pet_cod->TooltipValue = "";

			// pet_prt_cod
			$proceso_etapa->pet_prt_cod->HrefValue = "";
			$proceso_etapa->pet_prt_cod->TooltipValue = "";

			// pet_nom
			$proceso_etapa->pet_nom->HrefValue = "";
			$proceso_etapa->pet_nom->TooltipValue = "";

			// pet_ndd
			$proceso_etapa->pet_ndd->HrefValue = "";
			$proceso_etapa->pet_ndd->TooltipValue = "";

			// pet_ord
			$proceso_etapa->pet_ord->HrefValue = "";
			$proceso_etapa->pet_ord->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($proceso_etapa->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proceso_etapa->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $proceso_etapa;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $proceso_etapa->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($proceso_etapa->ExportAll) {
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
		if ($proceso_etapa->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($proceso_etapa, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($proceso_etapa->pet_cod);
				$ExportDoc->ExportCaption($proceso_etapa->pet_prt_cod);
				$ExportDoc->ExportCaption($proceso_etapa->pet_nom);
				$ExportDoc->ExportCaption($proceso_etapa->pet_ndd);
				$ExportDoc->ExportCaption($proceso_etapa->pet_ord);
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
				$proceso_etapa->CssClass = "";
				$proceso_etapa->CssStyle = "";
				$proceso_etapa->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($proceso_etapa->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('pet_cod', $proceso_etapa->pet_cod->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_prt_cod', $proceso_etapa->pet_prt_cod->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_nom', $proceso_etapa->pet_nom->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_ndd', $proceso_etapa->pet_ndd->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_ord', $proceso_etapa->pet_ord->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($proceso_etapa->pet_cod);
					$ExportDoc->ExportField($proceso_etapa->pet_prt_cod);
					$ExportDoc->ExportField($proceso_etapa->pet_nom);
					$ExportDoc->ExportField($proceso_etapa->pet_ndd);
					$ExportDoc->ExportField($proceso_etapa->pet_ord);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($proceso_etapa->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($proceso_etapa->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($proceso_etapa->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($proceso_etapa->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($proceso_etapa->ExportReturnUrl());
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
