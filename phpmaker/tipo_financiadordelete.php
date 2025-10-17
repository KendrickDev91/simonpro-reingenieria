<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "tipo_financiadorinfo.php" ?>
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
$tipo_financiador_delete = new ctipo_financiador_delete();
$Page =& $tipo_financiador_delete;

// Page init
$tipo_financiador_delete->Page_Init();

// Page main
$tipo_financiador_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var tipo_financiador_delete = new ew_Page("tipo_financiador_delete");

// page properties
tipo_financiador_delete.PageID = "delete"; // page ID
tipo_financiador_delete.FormID = "ftipo_financiadordelete"; // form ID
var EW_PAGE_ID = tipo_financiador_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
tipo_financiador_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
tipo_financiador_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
tipo_financiador_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $tipo_financiador_delete->LoadRecordset())
	$tipo_financiador_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($tipo_financiador_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$tipo_financiador_delete->Page_Terminate("tipo_financiadorlist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $tipo_financiador->TableCaption() ?><br><br>
<a href="<?php echo $tipo_financiador->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$tipo_financiador_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="tipo_financiador">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($tipo_financiador_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $tipo_financiador->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $tipo_financiador->tipo_financiador->FldCaption() ?></td>
		<td valign="top"><?php echo $tipo_financiador->controlable->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$tipo_financiador_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$tipo_financiador_delete->lRecCnt++;

	// Set row properties
	$tipo_financiador->CssClass = "";
	$tipo_financiador->CssStyle = "";
	$tipo_financiador->RowAttrs = array();
	$tipo_financiador->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$tipo_financiador_delete->LoadRowValues($rs);

	// Render row
	$tipo_financiador_delete->RenderRow();
?>
	<tr<?php echo $tipo_financiador->RowAttributes() ?>>
		<td<?php echo $tipo_financiador->tipo_financiador->CellAttributes() ?>>
<div<?php echo $tipo_financiador->tipo_financiador->ViewAttributes() ?>><?php echo $tipo_financiador->tipo_financiador->ListViewValue() ?></div></td>
		<td<?php echo $tipo_financiador->controlable->CellAttributes() ?>>
<div<?php echo $tipo_financiador->controlable->ViewAttributes() ?>><?php echo $tipo_financiador->controlable->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$tipo_financiador_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class ctipo_financiador_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'tipo_financiador';

	// Page object name
	var $PageObjName = 'tipo_financiador_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) $PageUrl .= "t=" . $tipo_financiador->TableVar . "&"; // Add page token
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
		global $objForm, $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) {
			if ($objForm)
				return ($tipo_financiador->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($tipo_financiador->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ctipo_financiador_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (tipo_financiador)
		$GLOBALS["tipo_financiador"] = new ctipo_financiador();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'tipo_financiador', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $tipo_financiador;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $tipo_financiador;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["tipo_financiador"] <> "") {
			$tipo_financiador->tipo_financiador->setQueryStringValue($_GET["tipo_financiador"]);
			$sKey .= $tipo_financiador->tipo_financiador->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("tipo_financiadorlist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			$sFilter .= "`tipo_financiador`='" . ew_AdjustSql($sKeyFld) . "' AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in tipo_financiador class, tipo_financiadorinfo.php

		$tipo_financiador->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$tipo_financiador->CurrentAction = $_POST["a_delete"];
		} else {
			$tipo_financiador->CurrentAction = "I"; // Display record
		}
		switch ($tipo_financiador->CurrentAction) {
			case "D": // Delete
				$tipo_financiador->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($tipo_financiador->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $tipo_financiador;
		$DeleteRows = TRUE;
		$sWrkFilter = $tipo_financiador->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in tipo_financiador class, tipo_financiadorinfo.php

		$tipo_financiador->CurrentFilter = $sWrkFilter;
		$sSql = $tipo_financiador->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $tipo_financiador->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['tipo_financiador'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($tipo_financiador->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($tipo_financiador->CancelMessage <> "") {
				$this->setMessage($tipo_financiador->CancelMessage);
				$tipo_financiador->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$tipo_financiador->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $tipo_financiador;

		// Call Recordset Selecting event
		$tipo_financiador->Recordset_Selecting($tipo_financiador->CurrentFilter);

		// Load List page SQL
		$sSql = $tipo_financiador->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$tipo_financiador->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $tipo_financiador;
		$sFilter = $tipo_financiador->KeyFilter();

		// Call Row Selecting event
		$tipo_financiador->Row_Selecting($sFilter);

		// Load SQL based on filter
		$tipo_financiador->CurrentFilter = $sFilter;
		$sSql = $tipo_financiador->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$tipo_financiador->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $tipo_financiador;
		$tipo_financiador->tipo_financiador->setDbValue($rs->fields('tipo_financiador'));
		$tipo_financiador->controlable->setDbValue($rs->fields('controlable'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $tipo_financiador;

		// Initialize URLs
		// Call Row_Rendering event

		$tipo_financiador->Row_Rendering();

		// Common render codes for all row types
		// tipo_financiador

		$tipo_financiador->tipo_financiador->CellCssStyle = ""; $tipo_financiador->tipo_financiador->CellCssClass = "";
		$tipo_financiador->tipo_financiador->CellAttrs = array(); $tipo_financiador->tipo_financiador->ViewAttrs = array(); $tipo_financiador->tipo_financiador->EditAttrs = array();

		// controlable
		$tipo_financiador->controlable->CellCssStyle = ""; $tipo_financiador->controlable->CellCssClass = "";
		$tipo_financiador->controlable->CellAttrs = array(); $tipo_financiador->controlable->ViewAttrs = array(); $tipo_financiador->controlable->EditAttrs = array();
		if ($tipo_financiador->RowType == EW_ROWTYPE_VIEW) { // View row

			// tipo_financiador
			$tipo_financiador->tipo_financiador->ViewValue = $tipo_financiador->tipo_financiador->CurrentValue;
			$tipo_financiador->tipo_financiador->CssStyle = "";
			$tipo_financiador->tipo_financiador->CssClass = "";
			$tipo_financiador->tipo_financiador->ViewCustomAttributes = "";

			// controlable
			$tipo_financiador->controlable->ViewValue = $tipo_financiador->controlable->CurrentValue;
			$tipo_financiador->controlable->CssStyle = "";
			$tipo_financiador->controlable->CssClass = "";
			$tipo_financiador->controlable->ViewCustomAttributes = "";

			// tipo_financiador
			$tipo_financiador->tipo_financiador->HrefValue = "";
			$tipo_financiador->tipo_financiador->TooltipValue = "";

			// controlable
			$tipo_financiador->controlable->HrefValue = "";
			$tipo_financiador->controlable->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($tipo_financiador->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$tipo_financiador->Row_Rendered();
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
}
?>
